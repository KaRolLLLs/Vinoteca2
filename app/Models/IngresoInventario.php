<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngresoInventario extends Model
{
    protected $fillable = ['vino_id', 'proveedor_id', 'cantidad', 'fecha_ingreso'];

    public function vino()
    {
        return $this->belongsTo(Vino::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
}
