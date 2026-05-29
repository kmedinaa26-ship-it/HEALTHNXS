<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bed extends Model
{
    protected $fillable = ['room_number', 'status'];

    // Relación: Una cama tiene un paciente asignado (si está ocupada)
    public function patient()
    {
        return $this->hasOne(Patient::class, 'bed_id');
    }
}
