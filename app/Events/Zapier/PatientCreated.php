<?php

namespace App\Events\Zapier;

use App\Models\Patient;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PatientCreated
{
    use Dispatchable, SerializesModels;

    public $patient;

    /**
     * Create a new event instance.
     */
    public function __construct(Patient $patient)
    {
        $this->patient = $patient;
    }

    /**
     * Get event data for Zapier
     */
    public function getZapierData(): array
    {
        return [
            'event_type' => 'patient_created',
            'patient' => $this->patient->toArray(),
            'timestamp' => now()->toISOString(),
        ];
    }
}
