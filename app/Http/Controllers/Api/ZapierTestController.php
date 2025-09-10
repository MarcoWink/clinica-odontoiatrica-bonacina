<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Zapier\ZapierService;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\ZapierLog;
use App\Events\Zapier\PatientCreated;
use App\Events\Zapier\AppointmentScheduled;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class ZapierTestController extends Controller
{
    protected $zapierService;

    public function __construct(ZapierService $zapierService)
    {
        $this->zapierService = $zapierService;
    }

    /**
     * Test sending a patient creation event to Zapier
     */
    public function testSendPatient(): JsonResponse
    {
        try {
            // Create test patient data
            $testPatient = [
                'id' => 999999,
                'first_name' => 'Test',
                'last_name' => 'Patient',
                'email' => 'test.patient@example.com',
                'phone' => '+1234567890',
                'date_of_birth' => '1990-01-01',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $startTime = microtime(true);
            
            // Send to Zapier
            $result = $this->zapierService->sendOutgoing('patient_created', $testPatient);
            
            $responseTime = (microtime(true) - $startTime) * 1000;

            return response()->json([
                'success' => $result['success'],
                'message' => 'Test patient data sent to Zapier',
                'tracking_id' => $result['tracking_id'] ?? null,
                'response_time_ms' => round($responseTime, 2),
                'queued' => $result['queued'] ?? false,
                'test_data' => $testPatient,
                'result' => $result,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to send test patient data'
            ], 500);
        }
    }

    /**
     * Test sending an appointment creation event to Zapier
     */
    public function testSendAppointment(): JsonResponse
    {
        try {
            // Create test appointment data
            $testAppointment = [
                'id' => 999999,
                'patient_id' => 999999,
                'date' => now()->addDays(7)->format('Y-m-d'),
                'time' => '10:00:00',
                'duration' => 60,
                'status' => 'scheduled',
                'notes' => 'Test appointment for Zapier integration',
                'created_at' => now(),
                'updated_at' => now(),
                'patient' => [
                    'id' => 999999,
                    'first_name' => 'Test',
                    'last_name' => 'Patient',
                    'email' => 'test.patient@example.com',
                    'phone' => '+1234567890',
                ],
            ];

            $startTime = microtime(true);
            
            // Send to Zapier
            $result = $this->zapierService->sendOutgoing('appointment_scheduled', $testAppointment);
            
            $responseTime = (microtime(true) - $startTime) * 1000;

            return response()->json([
                'success' => $result['success'],
                'message' => 'Test appointment data sent to Zapier',
                'tracking_id' => $result['tracking_id'] ?? null,
                'response_time_ms' => round($responseTime, 2),
                'queued' => $result['queued'] ?? false,
                'test_data' => $testAppointment,
                'result' => $result,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to send test appointment data'
            ], 500);
        }
    }

    /**
     * Test firing Laravel events that should trigger Zapier webhooks
     */
    public function testFireEvents(): JsonResponse
    {
        try {
            $results = [];

            // Create a test patient model (not saved to database)
            $testPatient = new Patient([
                'id' => 999999,
                'first_name' => 'Test',
                'last_name' => 'EventPatient',
                'email' => 'test.event@example.com',
                'phone' => '+1234567890',
                'date_of_birth' => '1990-01-01',
            ]);
            $testPatient->exists = true; // Make Laravel think it's saved

            // Fire PatientCreated event
            event(new PatientCreated($testPatient));
            $results['patient_created'] = 'Event fired successfully';

            // Create a test appointment model
            $testAppointment = new Appointment([
                'id' => 999999,
                'patient_id' => 999999,
                'date' => now()->addDays(7),
                'time' => '10:00:00',
                'duration' => 60,
                'status' => 'scheduled',
            ]);
            $testAppointment->exists = true;
            $testAppointment->setRelation('patient', $testPatient);

            // Fire AppointmentScheduled event
            event(new AppointmentScheduled($testAppointment));
            $results['appointment_scheduled'] = 'Event fired successfully';

            return response()->json([
                'success' => true,
                'message' => 'Test events fired successfully',
                'events' => $results,
                'note' => 'Check Zapier logs to see if webhooks were sent (events are processed asynchronously)'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to fire test events'
            ], 500);
        }
    }

    /**
     * Test sending to verified Zapier test endpoint
     */
    public function testZapierEndpoint(): JsonResponse
    {
        try {
            // Test data nel formato che funziona
            $testData = [
                'name' => 'Test Laravel',
                'email' => 'test@example.com',
                'type' => 'appointment_created',
                'timestamp' => now()->format('Y-m-d H:i:s'),
                'source' => 'laravel-clinic',
                'test_id' => uniqid('test_', true),
            ];

            $startTime = microtime(true);
            
            // Invia al test webhook
            $result = $this->zapierService->sendOutgoing('test_webhook', $testData);
            
            $responseTime = (microtime(true) - $startTime) * 1000;

            return response()->json([
                'success' => $result['success'],
                'message' => 'Test webhook sent to verified Zapier endpoint',
                'tracking_id' => $result['tracking_id'] ?? null,
                'response_time_ms' => round($responseTime, 2),
                'queued' => $result['queued'] ?? false,
                'test_data' => $testData,
                'webhook_url' => config('zapier.webhooks.test_webhook'),
                'result' => $result,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to send test webhook to Zapier'
            ], 500);
        }
    }

    /**
     * Test receiving a webhook from Zapier
     */
    public function testReceiveWebhook(Request $request): JsonResponse
    {
        try {
            // Create test webhook payload
            $testPayload = $request->all() ?: [
                'event_type' => 'test_webhook',
                'test_data' => [
                    'id' => 123,
                    'name' => 'Test Webhook',
                    'timestamp' => now()->toISOString(),
                ],
                'source' => 'zapier_test',
            ];

            // Process the webhook
            $result = $this->zapierService->processIncoming($testPayload);

            return response()->json([
                'success' => $result['success'],
                'message' => 'Test webhook processed',
                'tracking_id' => $result['tracking_id'],
                'payload' => $testPayload,
                'result' => $result,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to process test webhook'
            ], 500);
        }
    }

    /**
     * Get Zapier integration status and statistics
     */
    public function getStatus(): JsonResponse
    {
        try {
            $status = [
                'enabled' => $this->zapierService->isEnabled(),
                'health' => $this->zapierService->getHealthStatus(),
                'stats' => $this->zapierService->getStats(),
                'configuration' => [
                    'webhooks_configured' => count(array_filter(config('zapier.webhooks', []))),
                    'queue_enabled' => config('zapier.queue.enabled', false),
                    'logging_enabled' => !empty(config('zapier.logging.channel')),
                    'rate_limiting' => config('zapier.security.rate_limit.enabled', false),
                    'base_url' => $this->zapierService->getBaseUrl(),
                    'ngrok_enabled' => env('NGROK_ENABLED', false),
                    'environment' => config('app.env'),
                ],
                'endpoints' => $this->zapierService->getWebhookEndpoints(),
                'recent_logs' => ZapierLog::recent()
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function ($log) {
                        return [
                            'id' => $log->id,
                            'tracking_id' => $log->tracking_id,
                            'event_type' => $log->event_type,
                            'direction' => $log->direction,
                            'status' => $log->status,
                            'response_time' => $log->response_time,
                            'created_at' => $log->created_at,
                            'error_message' => $log->error_message,
                        ];
                    }),
            ];

            return response()->json([
                'success' => true,
                'status' => $status,
                'timestamp' => now()->toISOString(),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to get status'
            ], 500);
        }
    }

    /**
     * Get detailed logs for debugging
     */
    public function getLogs(Request $request): JsonResponse
    {
        try {
            $query = ZapierLog::query();

            // Filter by direction
            if ($request->has('direction')) {
                $query->where('direction', $request->direction);
            }

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filter by event type
            if ($request->has('event_type')) {
                $query->where('event_type', $request->event_type);
            }

            // Filter by date range
            if ($request->has('from')) {
                $query->where('created_at', '>=', $request->from);
            }

            if ($request->has('to')) {
                $query->where('created_at', '<=', $request->to);
            }

            // Limit results
            $limit = min($request->get('limit', 50), 100);
            
            $logs = $query->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'logs' => $logs,
                'count' => $logs->count(),
                'filters_applied' => $request->only(['direction', 'status', 'event_type', 'from', 'to']),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to retrieve logs'
            ], 500);
        }
    }

    /**
     * Clean up old logs
     */
    public function cleanupLogs(): JsonResponse
    {
        try {
            $deletedCount = $this->zapierService->cleanupLogs();

            return response()->json([
                'success' => true,
                'message' => "Cleaned up {$deletedCount} old log entries",
                'deleted_count' => $deletedCount,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to cleanup logs'
            ], 500);
        }
    }

    /**
     * Test webhook configuration
     */
    public function testConfiguration(): JsonResponse
    {
        try {
            $config = config('zapier');
            $issues = [];

            // Check if enabled
            if (!$config['enabled']) {
                $issues[] = 'Zapier integration is disabled';
            }

            // Check authentication
            if (empty($config['auth']['validation_token'])) {
                $issues[] = 'No validation token configured';
            }

            // Check webhook URLs
            $webhooks = $config['webhooks'] ?? [];
            $configuredWebhooks = array_filter($webhooks);
            
            if (empty($configuredWebhooks)) {
                $issues[] = 'No webhook URLs configured';
            }

            // Check queue configuration
            if ($config['queue']['enabled'] && empty($config['queue']['connection'])) {
                $issues[] = 'Queue enabled but no connection specified';
            }

            return response()->json([
                'success' => empty($issues),
                'configuration' => [
                    'enabled' => $config['enabled'],
                    'webhooks_configured' => count($configuredWebhooks),
                    'webhook_urls' => array_keys($configuredWebhooks),
                    'queue_enabled' => $config['queue']['enabled'],
                    'logging_channel' => $config['logging']['channel'],
                ],
                'issues' => $issues,
                'recommendations' => $this->getConfigurationRecommendations($config),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'message' => 'Failed to test configuration'
            ], 500);
        }
    }

    /**
     * Get configuration recommendations
     */
    protected function getConfigurationRecommendations(array $config): array
    {
        $recommendations = [];

        if (!$config['queue']['enabled']) {
            $recommendations[] = 'Enable queue for better performance';
        }

        if (!$config['security']['rate_limit']['enabled']) {
            $recommendations[] = 'Enable rate limiting for security';
        }

        if ($config['logging']['cleanup_days'] > 90) {
            $recommendations[] = 'Consider reducing log retention period';
        }

        return $recommendations;
    }
}
