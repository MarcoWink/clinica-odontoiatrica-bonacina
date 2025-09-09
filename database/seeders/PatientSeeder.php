<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample patients for testing
        $patients = [
            [
                'name' => 'Mario',
                'surname' => 'Rossi',
                'email' => 'mario.rossi@email.com',
                'phone' => '+39 123 456 7890',
                'date_of_birth' => '1980-05-15',
                'address' => 'Via Roma 123',
                'city' => 'Milano',
                'postal_code' => '20100',
                'tax_code' => 'RSSMRA80E15F205X',
                'medical_notes' => 'Patient has history of dental anxiety',
                'allergies' => 'Penicillin allergy',
                'first_visit_completed' => false,
            ],
            [
                'name' => 'Giulia',
                'surname' => 'Bianchi',
                'email' => 'giulia.bianchi@email.com',
                'phone' => '+39 098 765 4321',
                'date_of_birth' => '1992-03-22',
                'address' => 'Corso Venezia 45',
                'city' => 'Milano',
                'postal_code' => '20121',
                'tax_code' => 'BNCGLI92C62F205Y',
                'medical_notes' => null,
                'allergies' => null,
                'first_visit_completed' => true,
                'last_visit_date' => '2024-08-15',
            ],
            [
                'name' => 'Alessandro',
                'surname' => 'Verdi',
                'email' => 'alessandro.verdi@email.com',
                'phone' => '+39 345 678 9012',
                'date_of_birth' => '1975-11-08',
                'address' => 'Piazza Duomo 7',
                'city' => 'Milano',
                'postal_code' => '20122',
                'tax_code' => 'VRDLSN75S08F205Z',
                'medical_notes' => 'Regular hygiene patient, comes every 6 months',
                'allergies' => 'Latex allergy',
                'first_visit_completed' => true,
                'last_visit_date' => '2024-07-20',
            ],
        ];

        foreach ($patients as $patientData) {
            \App\Models\Patient::create($patientData);
        }
    }
}
