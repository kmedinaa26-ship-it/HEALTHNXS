<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Indication extends Model {
    protected $fillable = ['from_medico_id', 'to_medico_id', 'patient_id', 'message', 'priority', 'read'];
}
