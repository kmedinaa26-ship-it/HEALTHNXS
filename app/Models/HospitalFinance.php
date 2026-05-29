<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HospitalFinance extends Model {
    protected $fillable = ['concept', 'type', 'amount', 'category', 'date'];
}
