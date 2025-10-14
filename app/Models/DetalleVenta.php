<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $fillable = ['venta_id', 'vino_id', 'cantidad', 'precio_unitario', 'subtotal'];

    public function vino()
    {
        return $this->belongsTo(Vino::class);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }
}
