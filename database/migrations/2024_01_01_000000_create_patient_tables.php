<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Task 1 — Patients
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('gender');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->string('emergency_phone')->nullable();
            $table->string('blood_type')->nullable();
            $table->string('status')->default('Admitted'); // Admitted, Discharged, Outpatient
            $table->timestamps();
        });

        // Task 2 — Medical Records
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->string('diagnosis');
            $table->text('notes')->nullable();
            $table->string('attending_doctor');
            $table->date('record_date');
            $table->string('prescription')->nullable();
            $table->timestamps();
        });

        // Task 3 — Ward & Bed Assignments
        Schema::create('ward_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->string('ward');
            $table->string('bed');
            $table->string('status')->default('Occupied'); // Occupied, Available
            $table->timestamps();
        });

        // Task 4 — Admission & Discharge
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->date('admission_date');
            $table->date('discharge_date')->nullable();
            $table->string('attending_doctor');
            $table->string('department');
            $table->text('reason')->nullable();
            $table->string('status')->default('Admitted'); // Admitted, Discharged
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
        Schema::dropIfExists('ward_assignments');
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('patients');
    }
};