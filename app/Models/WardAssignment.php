<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WardAssignment extends Model
{
    protected $fillable = ['patient_id', 'ward', 'bed', 'status'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}