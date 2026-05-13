<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'patient_id', 'admission_date', 'discharge_date',
        'attending_doctor', 'department', 'reason', 'status'
    ];

    protected $casts = [
        'admission_date'  => 'date',
        'discharge_date'  => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}