<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserJWTController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\VinoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\IngresoInventarioController;
use App\Http\Controllers\DetalleVentaController;
use App\Http\Controllers\VentaController;

Route::middleware('auth:api')->group(function () {
    Route::post('/ventas', [VentaController::class, 'store']);
});

// Ruta pública SIN JWT
Route::get('/vinos', [VinoController::class, 'index']);


// CATEGORÍAS
Route::apiResource('categorias', CategoriaController::class);

// VINOS
Route::middleware('auth:api')->group(function () {
    Route::post('/vinos', [VinoController::class, 'store']);
    Route::get('/vinos/{id}', [VinoController::class, 'show']);
    Route::put('/vinos/{id}', [VinoController::class, 'update']);
    Route::delete('/vinos/{id}', [VinoController::class, 'destroy']);
});


// PROVEEDORES
Route::apiResource('proveedores', ProveedorController::class);

// INGRESOS AL INVENTARIO
Route::apiResource('ingresos-inventario', IngresoInventarioController::class);

Route::get('/vinos/categoria/{id}', [VinoController::class, 'porCategoria']);


// DETALLE DE VENTAS
Route::apiResource('detalle-ventas', DetalleVentaController::class);


Route::group(['prefix' => 'usuarios-jwt'], function () {
    // Rutas publicas
    Route::post('/register', [UserJWTController::class, 'register']);
    Route::post('/login', [UserJWTController::class, 'login']);

    // Rutas protegidas con JWT
    Route::group(['middleware' => 'auth:api'], function () {
        Route::get('/listar', [UserJWTController::class, 'listar']);
        Route::get('/refresh', [UserJWTController::class, 'refresh']);
        Route::get('/logout', [UserJWTController::class, 'logout']);
        Route::get('/miUsuario', [UserJWTController::class, 'miUsuario']);
        Route::put('/editarNombre', [UserJWTController::class, 'editarNombre']);
    });
});

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

