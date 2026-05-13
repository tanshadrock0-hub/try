<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;

Route::get('/', function () {
    return redirect('/patients');
});

// Task 1 — Register & update patients
Route::get('/patients',           [PatientController::class, 'index'])->name('patients.index');
Route::post('/patients',          [PatientController::class, 'store'])->name('patients.store');
Route::put('/patients/{id}',      [PatientController::class, 'update'])->name('patients.update');
Route::delete('/patients/{id}',   [PatientController::class, 'destroy'])->name('patients.destroy');

// Live search (autocomplete)
Route::get('/patients/search',    [PatientController::class, 'search'])->name('patients.search');

// Task 2 — Medical records
Route::post('/patients/{id}/medical-records',          [PatientController::class, 'storeMedicalRecord'])->name('patients.medical.store');
Route::delete('/medical-records/{id}',                 [PatientController::class, 'destroyMedicalRecord'])->name('patients.medical.destroy');

// Task 3 — Ward & bed assignment
Route::post('/patients/{id}/assign-ward',              [PatientController::class, 'assignWard'])->name('patients.ward');

// Task 4 — Admission & discharge
Route::post('/patients/{id}/admit',                    [PatientController::class, 'admit'])->name('patients.admit');
Route::post('/patients/{id}/discharge',                [PatientController::class, 'discharge'])->name('patients.discharge');