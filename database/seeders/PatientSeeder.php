<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use App\Models\MedicalRecord;
use App\Models\WardAssignment;
use App\Models\Admission;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            [
                'first_name' => 'Juan', 'last_name' => 'Dela Cruz',
                'date_of_birth' => '1985-03-12', 'gender' => 'Male',
                'phone' => '09171234567', 'email' => 'juan@email.com',
                'address' => '123 Rizal St, Cagayan de Oro', 'blood_type' => 'O+',
                'emergency_contact' => 'Maria Dela Cruz', 'emergency_phone' => '09171234568',
                'status' => 'Admitted',
                'ward' => 'Ward A', 'bed' => 'Bed 1',
                'admission_date' => '2026-05-01',
                'attending_doctor' => 'Dr. Maria Santos', 'department' => 'Cardiology',
                'reason' => 'Chest pain and shortness of breath',
                'diagnosis' => 'Hypertension', 'notes' => 'Patient stable, on medication',
                'prescription' => 'Amlodipine 5mg once daily',
            ],
            [
                'first_name' => 'Ana', 'last_name' => 'Reyes',
                'date_of_birth' => '1992-07-25', 'gender' => 'Female',
                'phone' => '09181234567', 'email' => 'ana@email.com',
                'address' => '456 Mabini St, Cagayan de Oro', 'blood_type' => 'A+',
                'emergency_contact' => 'Pedro Reyes', 'emergency_phone' => '09181234568',
                'status' => 'Admitted',
                'ward' => 'Ward B', 'bed' => 'Bed 3',
                'admission_date' => '2026-05-05',
                'attending_doctor' => 'Dr. James Tan', 'department' => 'General Medicine',
                'reason' => 'Fever and severe headache',
                'diagnosis' => 'Dengue Fever', 'notes' => 'IV fluids, platelet monitoring',
                'prescription' => 'Paracetamol 500mg every 6 hours',
            ],
            [
                'first_name' => 'Pedro', 'last_name' => 'Santos',
                'date_of_birth' => '1970-11-03', 'gender' => 'Male',
                'phone' => '09191234567', 'email' => 'pedro@email.com',
                'address' => '789 Bonifacio St, Iligan', 'blood_type' => 'B+',
                'emergency_contact' => 'Luz Santos', 'emergency_phone' => '09191234568',
                'status' => 'Discharged',
                'ward' => 'Ward C', 'bed' => 'Bed 2',
                'admission_date' => '2026-04-20',
                'attending_doctor' => 'Dr. Rosa Buena', 'department' => 'Orthopedics',
                'reason' => 'Fractured left leg',
                'diagnosis' => 'Tibial Fracture', 'notes' => 'Cast applied, follow-up in 4 weeks',
                'prescription' => 'Ibuprofen 400mg twice daily',
            ],
            [
                'first_name' => 'Maria', 'last_name' => 'Garcia',
                'date_of_birth' => '2005-01-18', 'gender' => 'Female',
                'phone' => '09201234567', 'email' => 'maria@email.com',
                'address' => '321 Luna St, Cagayan de Oro', 'blood_type' => 'AB+',
                'emergency_contact' => 'Jose Garcia', 'emergency_phone' => '09201234568',
                'status' => 'Admitted',
                'ward' => 'Pediatrics Ward', 'bed' => 'Bed 5',
                'admission_date' => '2026-05-10',
                'attending_doctor' => 'Dr. Clara Reyes', 'department' => 'Pediatrics',
                'reason' => 'Asthma attack',
                'diagnosis' => 'Bronchial Asthma', 'notes' => 'Nebulization every 4 hours',
                'prescription' => 'Salbutamol nebulization',
            ],
            [
                'first_name' => 'Jose', 'last_name' => 'Lim',
                'date_of_birth' => '1955-09-30', 'gender' => 'Male',
                'phone' => '09211234567', 'email' => 'jose@email.com',
                'address' => '654 Quezon St, Bukidnon', 'blood_type' => 'O-',
                'emergency_contact' => 'Teresa Lim', 'emergency_phone' => '09211234568',
                'status' => 'Admitted',
                'ward' => 'ICU', 'bed' => 'Bed 1',
                'admission_date' => '2026-05-11',
                'attending_doctor' => 'Dr. Maria Santos', 'department' => 'Cardiology',
                'reason' => 'Cardiac arrest',
                'diagnosis' => 'Myocardial Infarction', 'notes' => 'Critical condition, under monitoring',
                'prescription' => 'Aspirin 75mg, Nitroglycerin patch',
            ],
        ];

        foreach ($patients as $data) {
            $p = Patient::create([
                'first_name'        => $data['first_name'],
                'last_name'         => $data['last_name'],
                'date_of_birth'     => $data['date_of_birth'],
                'gender'            => $data['gender'],
                'phone'             => $data['phone'],
                'email'             => $data['email'],
                'address'           => $data['address'],
                'blood_type'        => $data['blood_type'],
                'emergency_contact' => $data['emergency_contact'],
                'emergency_phone'   => $data['emergency_phone'],
                'status'            => $data['status'],
            ]);

            WardAssignment::create([
                'patient_id' => $p->id,
                'ward'       => $data['ward'],
                'bed'        => $data['bed'],
                'status'     => $data['status'] === 'Admitted' ? 'Occupied' : 'Available',
            ]);

            Admission::create([
                'patient_id'       => $p->id,
                'admission_date'   => $data['admission_date'],
                'discharge_date'   => $data['status'] === 'Discharged' ? now()->toDateString() : null,
                'attending_doctor' => $data['attending_doctor'],
                'department'       => $data['department'],
                'reason'           => $data['reason'],
                'status'           => $data['status'],
            ]);

            MedicalRecord::create([
                'patient_id'       => $p->id,
                'diagnosis'        => $data['diagnosis'],
                'notes'            => $data['notes'],
                'attending_doctor' => $data['attending_doctor'],
                'record_date'      => $data['admission_date'],
                'prescription'     => $data['prescription'],
            ]);
        }
    }
}