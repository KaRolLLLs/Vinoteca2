<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Categoria;  // Ajusta el namespace según tu modelo
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index() {
        return Categoria::all();
    }

    public function store(Request $request) {
        $request->validate(['nombre' => 'required|string']);
        return Categoria::create($request->all());
    }

    public function show($id) {
        return Categoria::findOrFail($id);
    }

    public function update(Request $request, $id) {
        $categoria = Categoria::findOrFail($id);
        $categoria->update($request->all());
        return $categoria;
    }

    public function destroy($id) {
        Categoria::destroy($id);
        return response()->json(['mensaje' => 'Eliminado']);
    }
}
