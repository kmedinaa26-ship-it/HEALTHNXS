<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // <-- AÑADIDO
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Funciones de Rol para la lógica del Hospital
    public function isSuperAdmin() { return $this->role === 'superadmin'; }
    public function isNivelA() { return $this->role === 'A'; } // Doctorado
    public function isNivelB() { return $this->role === 'B'; } // Residente
    public function isNivelC() { return $this->role === 'C'; } // Pasante
}
