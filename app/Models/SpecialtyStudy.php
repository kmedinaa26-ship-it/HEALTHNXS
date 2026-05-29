<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SpecialtyStudy extends Model {
    protected $fillable = ['patient_id', 'doctor_id', 'type', 'study_name', 'status', 'results', 'observations'];
}
