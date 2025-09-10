<?php

namespace App\Listeners\Zapier;

use App\Services\Zapier\ZapierService;
use App\Events\Zapier\PatientCreated;
use App\Events\Zapier\PatientUpdated;
use App\Events\Zapier\AppointmentScheduled;
use App\Events\Zapier\AppointmentConfirmed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Exception;

class SendToZapier implements ShouldQueue
{
    use InteractsWithQueue;

    protected $zapierService;

    /**
     * Create the event listener.
     */
    public function __construct(ZapierService $zapierService)
    {
        $this->zapierService = $zapierService;
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        try {
            // Check if Zapier integration is enabled
            if (!$this->zapierService->isEnabled()) {
                return;
            }

            // Get event data and determine the webhook event name
            $eventData = $this->getEventData($event);
            $eventName = $this->getEventName($event);

            if (!$eventData || !$eventName) {
                Log::channel(config('zapier.logging.channel', 'zapier'))
                    ->warning('Unsupported event type for Zapier', [
                        'event_class' => get_class($event),
                    ]);
                return;
            }

            // Send to Zapier
            $result = $this->zapierService->sendOutgoing($eventName, $eventData);

            if (!$result['success']) {
                Log::channel(config('zapier.logging.channel', 'zapier'))
                    ->error('Failed to send event to Zapier', [
                        'event_name' => $eventName,
                        'error' => $result['error'] ?? 'Unknown error',
                        'tracking_id' => $result['tracking_id'] ?? null,
                    ]);
            }

        } catch (Exception $e) {
            Log::channel(config('zapier.logging.channel', 'zapier'))
                ->error('Exception in SendToZapier listener', [
                    'event_class' => get_class($event),
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

            // Re-throw to trigger retry if this is a queued listener
            throw $e;
        }
    }

    /**
     * Get event data from the event object
     */
    protected function getEventData(object $event): ?array
    {
        // For events that implement getZapierData method
        if (method_exists($event, 'getZapierData')) {
            return $event->getZapierData();
        }

        // For specific event types
        switch (get_class($event)) {
            case PatientCreated::class:
                return [
                    'event_type' => 'patient_created',
                    'patient' => $event->patient->toArray(),
                    'timestamp' => now()->toISOString(),
                ];

            case PatientUpdated::class:
                return [
                    'event_type' => 'patient_updated',
                    'patient' => $event->patient->toArray(),
                    'timestamp' => now()->toISOString(),
                ];

            case AppointmentScheduled::class:
                return [
                    'event_type' => 'appointment_scheduled',
                    'appointment' => $event->appointment->toArray(),
                    'patient' => $event->appointment->patient?->toArray(),
                    'timestamp' => now()->toISOString(),
                ];

            case AppointmentConfirmed::class:
                return [
                    'event_type' => 'appointment_confirmed',
                    'appointment' => $event->appointment->toArray(),
                    'patient' => $event->appointment->patient?->toArray(),
                    'timestamp' => now()->toISOString(),
                ];

            default:
                return null;
        }
    }

    /**
     * Get webhook event name from the event object
     */
    protected function getEventName(object $event): ?string
    {
        $eventMapping = config('zapier.event_mapping', []);
        $eventClass = get_class($event);

        if (isset($eventMapping[$eventClass])) {
            return $eventMapping[$eventClass];
        }

        // Fallback: convert class name to event name
        $className = class_basename($eventClass);
        return strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $className));
    }

    /**
     * Determine if the listener should be queued.
     */
    public function shouldQueue(object $event): bool
    {
        return config('zapier.queue.enabled', true);
    }

    /**
     * Handle a job failure.
     */
    public function failed(object $event, Exception $exception): void
    {
        Log::channel(config('zapier.logging.channel', 'zapier'))
            ->error('SendToZapier listener permanently failed', [
                'event_class' => get_class($event),
                'error' => $exception->getMessage(),
                'attempts' => $this->attempts(),
            ]);
    }
}
