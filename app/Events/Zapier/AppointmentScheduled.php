<?php

namespace App\Events\Zapier;

use App\Models\Appointment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AppointmentScheduled
{
    use Dispatchable, SerializesModels;

    public $appointment;

    /**
     * Create a new event instance.
     */
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Get event data for Zapier
     */
    public function getZapierData(): array
    {
        $appointmentData = $this->appointment->toArray();
        
        // Include patient data if available
        if ($this->appointment->patient) {
            $appointmentData['patient'] = $this->appointment->patient->toArray();
        }

        return [
            'event_type' => 'appointment_scheduled',
            'appointment' => $appointmentData,
            'timestamp' => now()->toISOString(),
        ];
    }
}
