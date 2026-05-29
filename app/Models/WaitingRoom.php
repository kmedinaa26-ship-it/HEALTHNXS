<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WaitingRoom extends Model {
    protected $table = 'waiting_room';
    protected $fillable = ['patient_id', 'reason', 'status'];
    public function patient() { return $this->belongsTo(Patient::class); }
}
