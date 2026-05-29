<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model {
    protected $fillable = ['name', 'curp', 'age', 'gender', 'status', 'diagnosis', 'allergies'];
    
    public function bed() { return $this->hasOne(Bed::class); }
}
