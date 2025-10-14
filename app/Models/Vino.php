<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vino extends Model
{
    protected $fillable = ['nombre', 'categoria_id', 'precio', 'stock', 'anio', 'descripcion', 'imagen_url'];



    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function ingresos()
    {
        return $this->hasMany(IngresoInventario::class);
    }

    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function porCategoria($id)
{
    return response()->json(
        \App\Models\Vino::where('categoria_id', $id)->get()
    );
}

}
