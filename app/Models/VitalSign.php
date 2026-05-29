<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VitalSign extends Model {
    protected $fillable = ['patient_id', 'staff_id', 'temperature', 'heart_rate', 'blood_pressure', 'notes'];
}
