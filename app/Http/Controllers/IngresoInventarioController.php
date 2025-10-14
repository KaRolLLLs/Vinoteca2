<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IngresoInventarioController extends Controller
{
    public function index() {
        return IngresoInventario::with(['vino', 'proveedor'])->get();
    }

    public function store(Request $request) {
        $request->validate([
            'vino_id' => 'required|exists:vinos,id',
            'proveedor_id' => 'required|exists:proveedores,id',
            'cantidad' => 'required|integer',
            'fecha_ingreso' => 'required|date'
        ]);
        return IngresoInventario::create($request->all());
    }

    public function show($id) {
        return IngresoInventario::with(['vino', 'proveedor'])->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $inv = IngresoInventario::findOrFail($id);
        $inv->update($request->all());
        return $inv;
    }

    public function destroy($id) {
        IngresoInventario::destroy($id);
        return response()->json(['mensaje' => 'Eliminado']);
    }
}

