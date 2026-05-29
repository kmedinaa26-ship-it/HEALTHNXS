<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    protected $fillable = ['staff_id', 'location', 'action', 'access_time'];

    // Desactivar timestamps automáticos porque nuestra tabla no los tiene
    public $timestamps = false;

    // Convertir access_time a objeto Carbon para poder usar diffForHumans()
    protected $casts = [
        'access_time' => 'datetime',
    ];
}
