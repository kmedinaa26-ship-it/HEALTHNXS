<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockMovement extends Model {
    protected $fillable = ['cuadro_basico_id', 'type', 'quantity', 'reference'];
    public function medicine() { return $this->belongsTo(CuadroBasico::class, 'cuadro_basico_id'); }
}
