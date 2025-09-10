<?php

namespace App\Listeners\Zapier;

use Illuminate\Support\Facades\Log;

class LogZapierActivity
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $logChannel = config('zapier.logging.channel', 'zapier');
        
        // Log basic event information
        $logData = [
            'event_class' => get_class($event),
            'timestamp' => now()->toISOString(),
        ];

        // Add specific data based on event type
        switch (get_class($event)) {
            case \App\Events\Zapier\PatientCreated::class:
                $logData['patient_id'] = $event->patient->id;
                $logData['patient_email'] = $event->patient->email;
                Log::channel($logChannel)->info('Patient created event fired', $logData);
                break;

            case \App\Events\Zapier\PatientUpdated::class:
                $logData['patient_id'] = $event->patient->id;
                $logData['patient_email'] = $event->patient->email;
                Log::channel($logChannel)->info('Patient updated event fired', $logData);
                break;

            case \App\Events\Zapier\AppointmentScheduled::class:
                $logData['appointment_id'] = $event->appointment->id;
                $logData['patient_id'] = $event->appointment->patient_id;
                $logData['appointment_date'] = $event->appointment->date;
                Log::channel($logChannel)->info('Appointment scheduled event fired', $logData);
                break;

            case \App\Events\Zapier\AppointmentConfirmed::class:
                $logData['appointment_id'] = $event->appointment->id;
                $logData['patient_id'] = $event->appointment->patient_id;
                Log::channel($logChannel)->info('Appointment confirmed event fired', $logData);
                break;

            case \App\Events\Zapier\ZapierEventReceived::class:
                $logData['payload_size'] = count($event->payload);
                $logData['event_type'] = $event->payload['event_type'] ?? 'unknown';
                $logData['success'] = $event->result['success'] ?? false;
                $logData['tracking_id'] = $event->result['tracking_id'] ?? null;
                Log::channel($logChannel)->info('Zapier webhook received', $logData);
                break;

            default:
                Log::channel($logChannel)->debug('Unknown Zapier event', $logData);
                break;
        }
    }
}
