<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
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
            'name' => $this->name,
            'surname' => $this->surname,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'address' => $this->address,
            'city' => $this->city,
            'postal_code' => $this->postal_code,
            'tax_code' => $this->tax_code,
            'medical_notes' => $this->medical_notes,
            'allergies' => $this->allergies,
            'first_visit_completed' => $this->first_visit_completed,
            'last_visit_date' => $this->last_visit_date?->format('Y-m-d'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            // Include relationships when loaded
            'appointments' => AppointmentResource::collection($this->whenLoaded('appointments')),
            'consent_forms' => ConsentFormResource::collection($this->whenLoaded('consentForms')),
            
            // Statistics
            'appointments_count' => $this->whenCounted('appointments'),
            'pending_appointments_count' => $this->whenCounted('appointments', function () {
                return $this->appointments()->where('status', 'scheduled')->count();
            }),
        ];
    }
}
