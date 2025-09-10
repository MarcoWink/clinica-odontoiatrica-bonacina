<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Zapier\ZapierService;
use App\Events\Zapier\ZapierEventReceived;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Exception;

class ZapierWebhookController extends Controller
{
    protected $zapierService;

    public function __construct(ZapierService $zapierService)
    {
        $this->zapierService = $zapierService;
    }

    /**
     * Handle incoming webhook from Zapier
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        try {
            // Rate limiting
            if (!$this->checkRateLimit($request)) {
                return response()->json([
                    'error' => 'Rate limit exceeded'
                ], 429);
            }

            // Validate authentication
            if (!$this->validateAuthentication($request)) {
                return response()->json([
                    'error' => 'Unauthorized'
                ], 401);
            }

            // Validate webhook signature if enabled
            if (!$this->validateSignature($request)) {
                return response()->json([
                    'error' => 'Invalid signature'
                ], 401);
            }

            // Get and validate payload
            $payload = $request->all();
            
            if (!$this->zapierService->validatePayload($payload)) {
                return response()->json([
                    'error' => 'Invalid payload'
                ], 400);
            }

            // Process the webhook
            $result = $this->zapierService->processIncoming($payload);

            // Fire event for other parts of the application
            event(new ZapierEventReceived($payload, $result));

            return response()->json([
                'success' => $result['success'],
                'tracking_id' => $result['tracking_id'],
                'message' => 'Webhook processed successfully'
            ], $result['success'] ? 200 : 500);

        } catch (Exception $e) {
            Log::channel(config('zapier.logging.channel', 'zapier'))
                ->error('Webhook processing failed', [
                    'error' => $e->getMessage(),
                    'payload' => $request->all(),
                    'headers' => $request->headers->all(),
                ]);

            return response()->json([
                'error' => 'Internal server error',
                'message' => config('app.debug') ? $e->getMessage() : 'Webhook processing failed'
            ], 500);
        }
    }

    /**
     * Handle specific event type webhooks
     */
    public function handleEventWebhook(Request $request, string $eventType): JsonResponse
    {
        try {
            // Add event type to payload
            $payload = array_merge($request->all(), [
                'event_type' => $eventType
            ]);

            // Validate authentication
            if (!$this->validateAuthentication($request)) {
                return response()->json([
                    'error' => 'Unauthorized'
                ], 401);
            }

            // Validate payload for specific event type
            if (!$this->validateEventPayload($eventType, $payload)) {
                return response()->json([
                    'error' => "Invalid payload for event type: {$eventType}"
                ], 400);
            }

            // Process the webhook
            $result = $this->zapierService->processIncoming($payload);

            // Fire specific event
            $this->fireSpecificEvent($eventType, $payload, $result);

            return response()->json([
                'success' => $result['success'],
                'tracking_id' => $result['tracking_id'],
                'event_type' => $eventType,
                'message' => 'Event webhook processed successfully'
            ], $result['success'] ? 200 : 500);

        } catch (Exception $e) {
            Log::channel(config('zapier.logging.channel', 'zapier'))
                ->error("Event webhook processing failed: {$eventType}", [
                    'error' => $e->getMessage(),
                    'payload' => $request->all(),
                    'event_type' => $eventType,
                ]);

            return response()->json([
                'error' => 'Internal server error',
                'message' => config('app.debug') ? $e->getMessage() : 'Event webhook processing failed'
            ], 500);
        }
    }

    /**
     * Health check endpoint for Zapier
     */
    public function healthCheck(): JsonResponse
    {
        try {
            $health = $this->zapierService->getHealthStatus();
            
            return response()->json([
                'status' => 'healthy',
                'service' => $health,
                'timestamp' => now()->toISOString(),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'timestamp' => now()->toISOString(),
            ], 503);
        }
    }

    /**
     * Get webhook statistics
     */
    public function getStats(): JsonResponse
    {
        try {
            $stats = $this->zapierService->getStats();
            
            return response()->json([
                'success' => true,
                'stats' => $stats,
                'timestamp' => now()->toISOString(),
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Validate authentication headers
     */
    protected function validateAuthentication(Request $request): bool
    {
        $token = config('zapier.auth.validation_token');
        
        if (!$token) {
            return true; // No authentication configured
        }

        $requiredHeaders = config('zapier.auth.required_headers', ['X-Zapier-Token']);
        
        foreach ($requiredHeaders as $header) {
            $value = $request->header($header);
            
            if (!$value || $value !== $token) {
                return false;
            }
        }

        return true;
    }

    /**
     * Validate webhook signature
     */
    protected function validateSignature(Request $request): bool
    {
        if (!config('zapier.security.validate_signatures', true)) {
            return true;
        }

        $signature = $request->header(config('zapier.auth.signature_header', 'X-Zapier-Signature'));
        $secret = config('zapier.auth.validation_token');
        
        if (!$signature || !$secret) {
            return false;
        }

        return $this->zapierService->validateWebhookSignature(
            $request->getContent(),
            $signature,
            $secret
        );
    }

    /**
     * Check rate limiting
     */
    protected function checkRateLimit(Request $request): bool
    {
        if (!config('zapier.security.rate_limit.enabled', true)) {
            return true;
        }

        $key = 'zapier_webhook:' . $request->ip();
        $maxRequests = config('zapier.security.rate_limit.max_requests', 100);
        $windowMinutes = config('zapier.security.rate_limit.window_minutes', 60);

        return RateLimiter::tooManyAttempts($key, $maxRequests) === false;
    }

    /**
     * Validate payload for specific event types
     */
    protected function validateEventPayload(string $eventType, array $payload): bool
    {
        $validators = [
            'appointment_confirmed' => function($data) {
                return isset($data['appointment_id']) && isset($data['patient_id']);
            },
            'payment_received' => function($data) {
                return isset($data['payment_id']) && isset($data['amount']);
            },
            'patient_updated' => function($data) {
                return isset($data['patient_id']);
            },
            // Add more validators as needed
        ];

        if (!isset($validators[$eventType])) {
            return true; // No specific validation for this event type
        }

        return $validators[$eventType]($payload);
    }

    /**
     * Fire specific events based on event type
     */
    protected function fireSpecificEvent(string $eventType, array $payload, array $result): void
    {
        $eventMap = [
            'appointment_confirmed' => \App\Events\Zapier\AppointmentConfirmed::class,
            'payment_received' => \App\Events\Zapier\PaymentReceived::class,
            'patient_updated' => \App\Events\Zapier\PatientUpdated::class,
            // Add more event mappings as needed
        ];

        if (isset($eventMap[$eventType]) && class_exists($eventMap[$eventType])) {
            event(new $eventMap[$eventType]($payload, $result));
        }
    }
}
