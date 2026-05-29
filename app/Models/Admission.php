<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Admission extends Model {
    protected $fillable = ['patient_id', 'bed_id', 'staff_id', 'assigned_doctor_id', 'reason', 'status'];
    public function patient() { return $this->belongsTo(Patient::class); }
    public function bed() { return $this->belongsTo(Bed::class); }
    public function doctor() { return $this->belongsTo(Staff::class, 'assigned_doctor_id'); }
}
