<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Dispensation extends Model {
    protected $fillable = ['prescription_id', 'staff_id', 'status'];
}
