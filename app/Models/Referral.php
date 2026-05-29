<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Referral extends Model {
    protected $fillable = ['patient_id', 'medico_id', 'hospital_destino', 'tipo_hospital', 'especialidad_requerida', 'razon', 'ficha_medica_resumen', 'status'];
}
