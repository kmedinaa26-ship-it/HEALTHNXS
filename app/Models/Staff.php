<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model {
    protected $fillable = [
        'user_id', 'role', 'name', 'cedula_profesional', 'is_verified', 'trust_score', 
        'specialty', 'specialty_id', 'contract_expiry', 'is_in_padron', 'level', 
        'has_doctorate', 'certifications_count',
        'curp', 'rfc', 'university', 'experience_years', 'status', 
        'assigned_department', 'documents_verified'
    ];

    public function user() { return $this->belongsTo(User::class); }
}
