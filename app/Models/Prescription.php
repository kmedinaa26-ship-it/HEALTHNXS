<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = ['patient_id', 'medico_c_id', 'medico_b_id', 'medico_a_id', 'medicamento', 'dosis', 'status', 'in_cuadro_basico', 'ia_notes', 'override_reason'];
}
