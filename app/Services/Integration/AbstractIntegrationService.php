<?php

namespace App\Services\Integration;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

abstract class AbstractIntegrationService
{
    protected $config;
    protected $logChannel;

    public function __construct()
    {
        $this->config = $this->getConfig();
        $this->logChannel = $this->getLogChannel();
    }

    /**
     * Get service-specific configuration
     */
    abstract protected function getConfig(): array;

    /**
     * Get log channel name for this service
     */
    abstract protected function getLogChannel(): string;

    /**
     * Authenticate with the external service
     */
    abstract public function authenticate(): bool;

    /**
     * Validate incoming payload structure
     */
    abstract public function validatePayload(array $data): bool;

    /**
     * Process incoming data from external service
     */
    abstract public function processIncoming(array $data): array;

    /**
     * Send outgoing data to external service
     */
    abstract public function sendOutgoing(string $event, array $data): array;

    /**
     * Transform Laravel model data to external service format
     */
    abstract public function transformOutgoingData(string $event, array $data): array;

    /**
     * Transform external service data to Laravel format
     */
    abstract public function transformIncomingData(array $data): array;

    /**
     * Log activity with standardized format
     */
    public function log(string $action, array $data, string $status, ?string $error = null): void
    {
        $logData = [
            'service' => static::class,
            'action' => $action,
            'status' => $status,
            'timestamp' => now(),
            'data_summary' => $this->summarizeData($data),
        ];

        if ($error) {
            $logData['error'] = $error;
        }

        Log::channel($this->logChannel)->{$this->getLogLevel($status)}($action, $logData);
    }

    /**
     * Make HTTP request with standard error handling
     */
    protected function makeRequest(string $method, string $url, array $data = [], array $headers = []): array
    {
        try {
            $response = Http::withHeaders($headers)
                ->timeout($this->config['timeout'] ?? 30)
                ->retry($this->config['retry_attempts'] ?? 3, $this->config['retry_delay'] ?? 1000)
                ->$method($url, $data);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status_code' => $response->status(),
                    'response_time' => $response->handlerStats()['total_time'] ?? null,
                ];
            }

            return [
                'success' => false,
                'error' => $response->body(),
                'status_code' => $response->status(),
                'response_time' => $response->handlerStats()['total_time'] ?? null,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'status_code' => 0,
                'response_time' => null,
            ];
        }
    }

    /**
     * Validate required configuration keys
     */
    protected function validateConfig(array $requiredKeys): bool
    {
        foreach ($requiredKeys as $key) {
            if (!isset($this->config[$key]) || empty($this->config[$key])) {
                throw new Exception("Missing required configuration: {$key}");
            }
        }
        return true;
    }

    /**
     * Check if service is enabled
     */
    public function isEnabled(): bool
    {
        return $this->config['enabled'] ?? false;
    }

    /**
     * Get health status of the service
     */
    public function getHealthStatus(): array
    {
        return [
            'service' => static::class,
            'enabled' => $this->isEnabled(),
            'authenticated' => $this->authenticate(),
            'last_check' => now(),
        ];
    }

    /**
     * Summarize data for logging (remove sensitive info)
     */
    protected function summarizeData(array $data): array
    {
        $summary = [];
        
        foreach ($data as $key => $value) {
            if (in_array(strtolower($key), ['password', 'token', 'secret', 'key', 'api_key'])) {
                $summary[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $summary[$key] = ['count' => count($value), 'keys' => array_keys($value)];
            } else {
                $summary[$key] = is_string($value) ? Str::limit($value, 50) : $value;
            }
        }

        return $summary;
    }

    /**
     * Get appropriate log level based on status
     */
    protected function getLogLevel(string $status): string
    {
        return match (strtolower($status)) {
            'success', 'completed' => 'info',
            'warning', 'retry' => 'warning',
            'error', 'failed' => 'error',
            default => 'debug',
        };
    }

    /**
     * Generate unique tracking ID for requests
     */
    protected function generateTrackingId(): string
    {
        return uniqid('integration_', true);
    }

    /**
     * Validate webhook signature if implemented by service
     */
    public function validateWebhookSignature(string $payload, string $signature, string $secret): bool
    {
        // Default implementation - override in specific services
        return true;
    }
}
