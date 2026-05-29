<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MedicalRecord extends Model {
    protected $fillable = ['patient_id', 'staff_id', 'specialty', 'visit_date', 'reason', 'physical_exploration', 'diagnosis_cie10', 'diagnosis_desc', 'prescription', 'antecedents', 'specialty_data'];
    protected $casts = ['antecedents' => 'array', 'specialty_data' => 'array'];
}
