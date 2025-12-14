<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'doctor_id',
        'patient_id',
        'appointment_date',
        'status',
        'notes'
    ];

    // Relaciones (opcional, pero recomendado)
    public function doctor()
    {
        return $this->belongsTo(\App\Models\User::class, 'doctor_id');
    }

    public function patient()
    {
        return $this->belongsTo(\App\Models\Patient::class);
    }
}
