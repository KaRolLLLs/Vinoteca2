<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vino;
use App\Models\Categoria;


class VinoController extends Controller
{
    public function index() {
        return Vino::with('categoria')->get();
    }

    public function store(Request $request) {
    $request->validate([
    'nombre' => 'required|string',
    'categoria_id' => 'required|exists:categorias,id',
    'precio' => 'required|numeric',
    'stock' => 'nullable|integer',
    'anio' => 'nullable|integer',
    'descripcion' => 'nullable|string',
    'imagen_url' => 'nullable|url',
]);


        return Vino::create($request->all());
    }

    public function show($id) {
        return Vino::with('categoria')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $vino = Vino::findOrFail($id);
        $vino->update($request->all());
        return $vino;
    }

    public function destroy($id) {
        Vino::destroy($id);
        return response()->json(['mensaje' => 'Eliminado']);
    }
}