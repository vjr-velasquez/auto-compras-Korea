<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'integer', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:1000000000'],
        ]);

        DB::transaction(function () use ($request, $datos): void {
            $producto = Producto::findOrFail($datos['producto_id']);
            $cantidad = (int) $datos['cantidad'];

            $actualizados = Producto::whereKey($producto->id)
                ->where('stock', '>=', $cantidad)
                ->decrement('stock', $cantidad);

            if ($actualizados === 0) {
                throw ValidationException::withMessages([
                    'cantidad' => 'No hay suficientes unidades disponibles.',
                ]);
            }

            Venta::create([
                'producto_id' => $producto->id,
                'registrada_por' => $request->user()->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio,
            ]);
        });

        return redirect()->route('panel')->with('mensaje', 'Venta de prueba registrada.');
    }
}
