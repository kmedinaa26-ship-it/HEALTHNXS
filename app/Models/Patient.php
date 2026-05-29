<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = ['name', 'status', 'bed_id', 'insurance_id'];

    // Relación: Un paciente pertenece a una cama
    public function bed()
    {
        return $this->belongsTo(Bed::class);
    }

    // Relación: Un paciente pertenece a una aseguradora
    public function insurance()
    {
        return $this->belongsTo(Insurance::class);
    }
}
