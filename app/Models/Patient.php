<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'date_of_birth', 'gender',
        'phone', 'email', 'address', 'emergency_contact',
        'emergency_phone', 'blood_type', 'status'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth->age;
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function wardAssignment()
    {
        return $this->hasOne(WardAssignment::class)->latest();
    }

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }

    public function latestAdmission()
    {
        return $this->hasOne(Admission::class)->latestOfMany('admission_date');
    }
}