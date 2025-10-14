<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Vino;
use DB;
use Exception;

class DetalleVentaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'detalles' => 'required|array|min:1',
            'detalles.*.vino_id' => 'required|exists:vinos,id',
            'detalles.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $total = 0;
            $venta = Venta::create([
                'user_id' => Auth::guard('api')->id(),
                'total' => 0, // provisional
            ]);

            foreach ($request->detalles as $detalle) {
                $vino = Vino::findOrFail($detalle['vino_id']);

                if ($vino->stock < $detalle['cantidad']) {
                    throw new Exception("Stock insuficiente para el vino: {$vino->nombre}");
                }

                $precio = $vino->precio;
                $subtotal = $precio * $detalle['cantidad'];
                $total += $subtotal;

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'vino_id' => $vino->id,
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal,
                ]);

                // Descontar stock
                $vino->stock -= $detalle['cantidad'];
                $vino->save();
            }

            // Actualizar total
            $venta->total = $total;
            $venta->save();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Venta registrada exitosamente',
                'venta' => $venta->load('detalles.vino'),
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Error al registrar la venta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
