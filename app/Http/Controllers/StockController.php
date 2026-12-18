<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ]);

        $producto->update($datos);

        return redirect()->route('panel')->with('mensaje', 'Existencias actualizadas.');
    }
}
