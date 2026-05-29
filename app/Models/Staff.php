<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = ['name', 'level', 'specialty_id'];

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }
}
