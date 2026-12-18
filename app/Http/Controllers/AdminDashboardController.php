<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $productos = Producto::orderBy('stock')->orderBy('nombre')->get();
        $alertas = $productos->filter(fn (Producto $producto) => $producto->stock < 5);
        $masVendidos = Producto::withTrashed()->whereHas('ventas')
            ->withSum('ventas as unidades_vendidas', 'cantidad')
            ->orderByDesc('unidades_vendidas')
            ->limit(5)
            ->get();
        $unidadesVendidas = Venta::sum('cantidad');

        return view('panel', compact('productos', 'alertas', 'masVendidos', 'unidadesVendidas'));
    }
}
