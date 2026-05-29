<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PharmacyInventory extends Model {
    protected $fillable = ['name', 'type', 'active_ingredient', 'stock', 'min_stock', 'expiry_date', 'lote', 'cost'];
}
