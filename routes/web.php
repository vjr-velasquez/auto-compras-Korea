<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Models\Producto;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/productos');
Route::redirect('/empleados', '/productos');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::view('/planes', 'planes')->name('planes');

Route::middleware('auth')->group(function () {
    Route::get('/mis-pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
});

Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/panel', [AdminDashboardController::class, 'index'])->name('panel');
    Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/productos/{producto}/editar', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    Route::patch('/admin/productos/{producto}/stock', [StockController::class, 'update'])->name('admin.stock.update');
    Route::post('/admin/ventas', [VentaController::class, 'store'])->name('admin.ventas.store');
});

Route::get('/carrito', function () {
    $cantidades = session('carrito', []);
    $items = [];
    $total = 0;

    $productos = Producto::whereIn('id', array_keys($cantidades))->get();

    foreach ($productos as $producto) {
        $cantidad = $cantidades[$producto->id] ?? 0;

        if ($cantidad > 0) {
            $subtotal = $producto->precio * $cantidad;
            $items[] = compact('producto', 'cantidad', 'subtotal');
            $total += $subtotal;
        }
    }

    return view('carrito', compact('items', 'total'));
})->name('carrito.index');

Route::post('/carrito/{id}', function (int $id) {
    $producto = Producto::findOrFail($id);

    $carrito = session('carrito', []);
    if (($carrito[$id] ?? 0) >= $producto->stock) {
        return redirect()->route('productos.index')->withErrors([
            'carrito' => 'No hay más unidades disponibles de este producto.',
        ]);
    }
    $carrito[$id] = ($carrito[$id] ?? 0) + 1;
    session(['carrito' => $carrito]);

    return redirect()->route('carrito.index')->with('mensaje', 'Producto agregado al carrito.');
})->name('carrito.agregar');

Route::post('/carrito/{id}/eliminar', function (int $id) {
    $carrito = session('carrito', []);
    unset($carrito[$id]);
    session(['carrito' => $carrito]);

    return redirect()->route('carrito.index');
})->name('carrito.eliminar');
