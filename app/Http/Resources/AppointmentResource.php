<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'appointment_type' => $this->appointment_type,
            'appointment_date' => $this->appointment_date?->format('Y-m-d'),
            'appointment_time' => $this->appointment_time?->format('H:i'),
            'appointment_datetime' => $this->appointment_date_time,
            'duration_minutes' => $this->duration_minutes,
            'status' => $this->status,
            'notes' => $this->notes,
            'reminder_sent_at' => $this->reminder_sent_at?->format('Y-m-d H:i:s'),
            'confirmation_sent_at' => $this->confirmation_sent_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            // Include relationships when loaded
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'consent_forms' => ConsentFormResource::collection($this->whenLoaded('consentForms')),
        ];
    }
}
