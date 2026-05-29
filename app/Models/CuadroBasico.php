<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CuadroBasico extends Model {
    protected $table = 'cuadro_basico';
    protected $fillable = ['nombre_medicamento', 'sustancia_activa', 'costo_aprox', 'vigente', 'stock', 'expiry_date', 'lote', 'supplier_id'];
    public function supplier() { return $this->belongsTo(Supplier::class); }
}
