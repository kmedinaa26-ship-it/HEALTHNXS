<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Bed extends Model {
    protected $fillable = ['code', 'floor', 'zone', 'status', 'patient_id', 'priority_level'];
    
    public function patient() { return $this->belongsTo(Patient::class); }
}
