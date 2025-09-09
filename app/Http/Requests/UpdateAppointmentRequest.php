<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id' => 'sometimes|required|exists:patients,id',
            'appointment_type' => 'sometimes|required|in:first_visit,hygiene',
            'appointment_date' => 'sometimes|required|date|after:today',
            'appointment_time' => 'sometimes|required|date_format:H:i',
            'duration_minutes' => 'nullable|integer|min:15|max:240',
            'status' => 'sometimes|required|in:scheduled,confirmed,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'patient_id.required' => 'The patient field is required.',
            'patient_id.exists' => 'The selected patient does not exist.',
            'appointment_type.required' => 'The appointment type field is required.',
            'appointment_type.in' => 'The appointment type must be either first visit or hygiene.',
            'appointment_date.required' => 'The appointment date field is required.',
            'appointment_date.after' => 'The appointment date must be after today.',
            'appointment_time.required' => 'The appointment time field is required.',
            'appointment_time.date_format' => 'The appointment time must be in HH:MM format.',
            'duration_minutes.integer' => 'The duration must be a number.',
            'duration_minutes.min' => 'The duration must be at least 15 minutes.',
            'duration_minutes.max' => 'The duration must not exceed 240 minutes.',
            'status.in' => 'The status must be one of: scheduled, confirmed, completed, cancelled.',
        ];
    }
}
