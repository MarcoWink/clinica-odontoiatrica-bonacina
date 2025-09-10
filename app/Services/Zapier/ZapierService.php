<?php

namespace App\Services\Zapier;

use App\Services\Integration\AbstractIntegrationService;
use App\Models\ZapierLog;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Queue;
use App\Jobs\SendZapierWebhook;
use Exception;

class ZapierService extends AbstractIntegrationService
{
    protected function getConfig(): array
    {
        return Config::get('zapier', []);
    }

    protected function getLogChannel(): string
    {
        return $this->config['logging']['channel'] ?? 'zapier';
    }

    public function authenticate(): bool
    {
        // For Zapier, authentication is typically done via tokens in headers
        // This method validates that we have the necessary configuration
        return !empty($this->config['auth']['validation_token']);
    }

    public function validatePayload(array $data): bool
    {
        // Basic payload validation
        if (empty($data)) {
            return false;
        }

        // Add specific validation rules here based on your needs
        return true;
    }

    public function processIncoming(array $data): array
    {
        $trackingId = $this->generateTrackingId();
        
        try {
            // Log incoming webhook
            $logEntry = $this->createLogEntry([
                'tracking_id' => $trackingId,
                'event_type' => $data['event_type'] ?? 'unknown',
                'direction' => ZapierLog::DIRECTION_INCOMING,
                'payload' => $data,
                'status' => ZapierLog::STATUS_PENDING,
            ]);

            // Transform incoming data
            $transformedData = $this->transformIncomingData($data);
            
            // Process the data (trigger internal Laravel events/actions)
            $result = $this->triggerInternalActions($transformedData);
            
            // Update log with success
            $this->updateLogEntry($logEntry, [
                'status' => ZapierLog::STATUS_SUCCESS,
                'response' => $result,
            ]);

            $this->log('incoming_processed', $data, 'success');

            return [
                'success' => true,
                'tracking_id' => $trackingId,
                'result' => $result,
            ];

        } catch (Exception $e) {
            // Update log with error
            if (isset($logEntry)) {
                $this->updateLogEntry($logEntry, [
                    'status' => ZapierLog::STATUS_FAILED,
                    'error_message' => $e->getMessage(),
                ]);
            }

            $this->log('incoming_failed', $data, 'error', $e->getMessage());

            return [
                'success' => false,
                'tracking_id' => $trackingId,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function sendOutgoing(string $event, array $data): array
    {
        if (!$this->isEnabled()) {
            return ['success' => false, 'error' => 'Zapier integration is disabled'];
        }

        $trackingId = $this->generateTrackingId();

        try {
            // Get webhook URL for this event
            $webhookUrl = $this->getWebhookUrl($event);
            if (!$webhookUrl) {
                throw new Exception("No webhook URL configured for event: {$event}");
            }

            // Transform outgoing data
            $transformedData = $this->transformOutgoingData($event, $data);

            // Create log entry
            $logEntry = $this->createLogEntry([
                'tracking_id' => $trackingId,
                'event_type' => $event,
                'direction' => ZapierLog::DIRECTION_OUTGOING,
                'webhook_url' => $webhookUrl,
                'payload' => $transformedData,
                'status' => ZapierLog::STATUS_PENDING,
            ]);

            // Send synchronously or queue based on configuration
            if ($this->config['queue']['enabled'] ?? true) {
                $this->queueWebhook($event, $transformedData, $webhookUrl, $trackingId);
                
                return [
                    'success' => true,
                    'tracking_id' => $trackingId,
                    'queued' => true,
                ];
            } else {
                return $this->sendWebhookNow($event, $transformedData, $webhookUrl, $trackingId, $logEntry);
            }

        } catch (Exception $e) {
            if (isset($logEntry)) {
                $this->updateLogEntry($logEntry, [
                    'status' => ZapierLog::STATUS_FAILED,
                    'error_message' => $e->getMessage(),
                ]);
            }

            $this->log('outgoing_failed', $data, 'error', $e->getMessage());

            return [
                'success' => false,
                'tracking_id' => $trackingId,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function transformOutgoingData(string $event, array $data): array
    {
        $eventType = $this->getEventTypeFromEvent($event);
        $transformation = $this->config['transformations'][$eventType] ?? [];

        if (empty($transformation)) {
            return $data;
        }

        $transformed = [];

        // Include only specified fields
        if (!empty($transformation['include_fields'])) {
            foreach ($transformation['include_fields'] as $field) {
                if (isset($data[$field])) {
                    $transformed[$field] = $data[$field];
                }
            }
        } else {
            $transformed = $data;
        }

        // Exclude specified fields
        if (!empty($transformation['exclude_fields'])) {
            foreach ($transformation['exclude_fields'] as $field) {
                unset($transformed[$field]);
            }
        }

        // Transform dates
        if (!empty($transformation['date_format'])) {
            foreach ($transformed as $key => $value) {
                if (in_array($key, ['created_at', 'updated_at', 'signed_at', 'date_of_birth']) && $value) {
                    $transformed[$key] = \Carbon\Carbon::parse($value)->format($transformation['date_format']);
                }
            }
        }

        // Add metadata
        $transformed['_zapier_metadata'] = [
            'event' => $event,
            'timestamp' => now()->toISOString(),
            'source' => 'laravel-clinic',
        ];

        return $transformed;
    }

    public function transformIncomingData(array $data): array
    {
        // Remove Zapier metadata
        unset($data['_zapier_metadata']);

        // Transform dates to Laravel format
        foreach ($data as $key => $value) {
            if (in_array($key, ['created_at', 'updated_at', 'date_of_birth']) && $value) {
                $data[$key] = \Carbon\Carbon::parse($value);
            }
        }

        return $data;
    }

    protected function sendWebhookNow(string $event, array $data, string $webhookUrl, string $trackingId, ZapierLog $logEntry): array
    {
        $startTime = microtime(true);

        $headers = [
            'Content-Type' => 'application/json',
            'User-Agent' => $this->config['http']['user_agent'] ?? 'Laravel-Zapier-Integration/1.0',
            'X-Zapier-Event' => $event,
            'X-Zapier-Tracking-ID' => $trackingId,
        ];

        // Add authentication header if configured
        if (!empty($this->config['auth']['validation_token'])) {
            $headers['X-Zapier-Token'] = $this->config['auth']['validation_token'];
        }

        $response = $this->makeRequest('post', $webhookUrl, $data, $headers);
        $responseTime = (microtime(true) - $startTime) * 1000; // Convert to milliseconds

        // Update log entry
        $this->updateLogEntry($logEntry, [
            'response' => $response['data'] ?? null,
            'status' => $response['success'] ? ZapierLog::STATUS_SUCCESS : ZapierLog::STATUS_FAILED,
            'response_time' => $responseTime,
            'error_message' => $response['success'] ? null : $response['error'],
            'headers' => $headers,
        ]);

        if ($response['success']) {
            $this->log('webhook_sent', $data, 'success');
        } else {
            $this->log('webhook_failed', $data, 'error', $response['error']);
        }

        return [
            'success' => $response['success'],
            'tracking_id' => $trackingId,
            'response_time' => $responseTime,
            'response' => $response,
        ];
    }

    protected function queueWebhook(string $event, array $data, string $webhookUrl, string $trackingId): void
    {
        Queue::connection($this->config['queue']['connection'] ?? 'default')
            ->pushOn(
                $this->config['queue']['queue_name'] ?? 'zapier',
                new SendZapierWebhook($event, $data, $webhookUrl, $trackingId)
            );
    }

    protected function getWebhookUrl(string $event): ?string
    {
        return $this->config['webhooks'][$event] ?? null;
    }

    protected function getEventTypeFromEvent(string $event): string
    {
        // Extract event type from event name for transformation lookup
        // e.g., 'patient_created' -> 'patient'
        $parts = explode('_', $event);
        return $parts[0] ?? $event;
    }

    protected function triggerInternalActions(array $data): array
    {
        // This method should trigger appropriate Laravel events/actions
        // based on the incoming webhook data
        
        $eventType = $data['event_type'] ?? 'unknown';
        
        switch ($eventType) {
            case 'appointment_confirmed':
                // Trigger appointment confirmation logic
                break;
            case 'payment_received':
                // Trigger payment processing logic
                break;
            // Add more cases as needed
        }

        return [
            'processed' => true,
            'event_type' => $eventType,
            'timestamp' => now(),
        ];
    }

    protected function createLogEntry(array $data): ZapierLog
    {
        return ZapierLog::create($data);
    }

    protected function updateLogEntry(ZapierLog $logEntry, array $data): void
    {
        $logEntry->update($data);
    }

    public function validateWebhookSignature(string $payload, string $signature, string $secret): bool
    {
        if (!$this->config['security']['validate_signatures']) {
            return true;
        }

        $expectedSignature = hash_hmac('sha256', $payload, $secret);
        
        return hash_equals($expectedSignature, $signature);
    }

    public function getStats(): array
    {
        return [
            'total_logs' => ZapierLog::count(),
            'success_rate' => ZapierLog::getSuccessRate(),
            'avg_response_time' => ZapierLog::getAverageResponseTime(),
            'recent_failures' => ZapierLog::failed()->recent()->count(),
            'last_24h' => [
                'incoming' => ZapierLog::incoming()->recent()->count(),
                'outgoing' => ZapierLog::outgoing()->recent()->count(),
                'successful' => ZapierLog::successful()->recent()->count(),
                'failed' => ZapierLog::failed()->recent()->count(),
            ],
        ];
    }

    public function cleanupLogs(): int
    {
        $daysToKeep = $this->config['logging']['cleanup_days'] ?? 30;
        return ZapierLog::cleanup($daysToKeep);
    }

    /**
     * Get the appropriate base URL (ngrok in local, APP_URL in production)
     */
    public function getBaseUrl(): string
    {
        $isLocal = config('app.env') === 'local';
        $ngrokEnabled = config('app.env') === 'local' && env('NGROK_ENABLED', false);
        
        if ($isLocal && $ngrokEnabled && env('NGROK_URL')) {
            return env('NGROK_URL');
        }
        
        return config('app.url', 'http://localhost');
    }

    /**
     * Get webhook URLs for documentation/debugging
     */
    public function getWebhookEndpoints(): array
    {
        $baseUrl = $this->getBaseUrl();
        
        return [
            'main_webhook' => $baseUrl . '/api/zapier/webhook',
            'event_webhook' => $baseUrl . '/api/zapier/webhook/{eventType}',
            'health_check' => $baseUrl . '/api/zapier/health',
            'stats' => $baseUrl . '/api/zapier/stats',
            'test_endpoints' => [
                'send_patient' => $baseUrl . '/api/zapier/test/send-patient',
                'send_appointment' => $baseUrl . '/api/zapier/test/send-appointment',
                'fire_events' => $baseUrl . '/api/zapier/test/fire-events',
                'status' => $baseUrl . '/api/zapier/test/status',
            ],
        ];
    }
}
