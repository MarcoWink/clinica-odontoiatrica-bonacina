<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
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
        $patientId = $this->route('patient');
        
        return [
            'name' => 'sometimes|required|string|max:255',
            'surname' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:patients,email,' . $patientId,
            'phone' => 'sometimes|required|string|max:20',
            'date_of_birth' => 'sometimes|required|date|before:today',
            'address' => 'sometimes|required|string|max:500',
            'city' => 'sometimes|required|string|max:255',
            'postal_code' => 'sometimes|required|string|max:10',
            'tax_code' => 'sometimes|required|string|size:16|unique:patients,tax_code,' . $patientId . '|regex:/^[A-Z]{6}[0-9]{2}[A-Z][0-9]{2}[A-Z][0-9]{3}[A-Z]$/',
            'medical_notes' => 'nullable|string|max:2000',
            'allergies' => 'nullable|string|max:1000',
            'first_visit_completed' => 'sometimes|boolean',
            'last_visit_date' => 'nullable|date',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'surname.required' => 'The surname field is required.',
            'email.required' => 'The email field is required.',
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'The phone field is required.',
            'date_of_birth.required' => 'The date of birth field is required.',
            'date_of_birth.before' => 'The date of birth must be before today.',
            'address.required' => 'The address field is required.',
            'city.required' => 'The city field is required.',
            'postal_code.required' => 'The postal code field is required.',
            'tax_code.required' => 'The tax code field is required.',
            'tax_code.unique' => 'This tax code is already registered.',
            'tax_code.regex' => 'The tax code format is invalid.',
        ];
    }
}
