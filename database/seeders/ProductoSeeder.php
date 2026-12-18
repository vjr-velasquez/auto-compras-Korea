<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Auriculares inalámbricos', 'categoria' => 'Audio', 'precio' => 299, 'icono' => '🎧', 'stock' => 10],
            ['nombre' => 'Teclado mecánico', 'categoria' => 'Accesorios', 'precio' => 449, 'icono' => '⌨️', 'stock' => 8],
            ['nombre' => 'Cámara digital', 'categoria' => 'Fotografía', 'precio' => 1299, 'icono' => '📷', 'stock' => 5],
        ];

        foreach ($productos as $producto) {
            Producto::firstOrCreate(['nombre' => $producto['nombre']], $producto);
        }
    }
}
