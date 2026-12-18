<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PedidoController extends Controller
{
    public function index(Request $request): View
    {
        $pedidos = $request->user()->pedidos()
            ->with('ventas')
            ->orderByDesc('id')
            ->paginate(10);

        return view('pedidos', compact('pedidos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cantidades = session('carrito', []);

        if (empty($cantidades)) {
            return redirect()->route('carrito.index')->withErrors([
                'carrito' => 'Agrega al menos un producto antes de confirmar el pedido.',
            ]);
        }

        ksort($cantidades, SORT_NUMERIC);

        try {
            DB::transaction(function () use ($request, $cantidades): void {
                $pedido = Pedido::create([
                    'user_id' => $request->user()->id,
                    'total_centavos' => 0,
                    'estado' => 'prueba',
                ]);
                $totalCentavos = 0;

                foreach ($cantidades as $id => $cantidad) {
                    if (! ctype_digit((string) $id) || ! is_numeric($cantidad) || (int) $cantidad < 1) {
                        throw ValidationException::withMessages(['carrito' => 'El carrito contiene una cantidad inválida.']);
                    }

                    $producto = Producto::find($id);
                    if (! $producto) {
                        throw ValidationException::withMessages(['carrito' => 'Un producto del carrito ya no está disponible.']);
                    }

                    $cantidad = (int) $cantidad;
                    $actualizados = Producto::whereKey($producto->id)
                        ->where('stock', '>=', $cantidad)
                        ->decrement('stock', $cantidad);

                    if ($actualizados === 0) {
                        throw ValidationException::withMessages([
                            'carrito' => 'No hay suficientes unidades de '.$producto->nombre.'. Revisa tu carrito.',
                        ]);
                    }

                    $pedido->ventas()->create([
                        'producto_id' => $producto->id,
                        'registrada_por' => $request->user()->id,
                        'nombre_producto' => $producto->nombre,
                        'cantidad' => $cantidad,
                        'precio_unitario' => $producto->precio,
                    ]);

                    $totalCentavos += (int) round(((float) $producto->precio) * 100) * $cantidad;
                }

                $pedido->update(['total_centavos' => $totalCentavos]);
            });
        } catch (ValidationException $e) {
            return redirect()->route('carrito.index')->withErrors($e->errors());
        }

        $request->session()->forget('carrito');

        return redirect()->route('pedidos.index')->with('mensaje', 'Pedido de prueba confirmado. No se realizó ningún cobro.');
    }
}
