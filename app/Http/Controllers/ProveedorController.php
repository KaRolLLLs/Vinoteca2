<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index() {
        return Proveedor::all();
    }

    public function store(Request $request) {
        $request->validate(['nombre' => 'required']);
        return Proveedor::create($request->all());
    }

    public function show($id) {
        return Proveedor::findOrFail($id);
    }

    public function update(Request $request, $id) {
        $prov = Proveedor::findOrFail($id);
        $prov->update($request->all());
        return $prov;
    }

    public function destroy($id) {
        Proveedor::destroy($id);
        return response()->json(['mensaje' => 'Eliminado']);
    }
}
