<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductosTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_producto_creado_aparece_en_el_catalogo(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post(route('productos.store'), [
            'nombre' => 'Monitor de prueba',
            'categoria' => 'Pantallas',
            'precio' => '599.90',
            'stock' => 10,
        ])->assertRedirect(route('productos.index'));

        $this->assertDatabaseHas('productos', ['nombre' => 'Monitor de prueba']);
        $this->get(route('productos.index'))
            ->assertOk()
            ->assertSee('Monitor de prueba');
    }

    public function test_el_precio_debe_ser_positivo(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post(route('productos.store'), [
            'nombre' => 'Producto inválido',
            'categoria' => 'Pruebas',
            'precio' => '-1',
            'stock' => 10,
        ])->assertSessionHasErrors('precio');

        $this->assertDatabaseMissing('productos', ['nombre' => 'Producto inválido']);
    }

    public function test_un_producto_guardado_se_puede_agregar_al_carrito(): void
    {
        $producto = Producto::create([
            'nombre' => 'Mouse de prueba',
            'categoria' => 'Accesorios',
            'precio' => 59.90,
            'stock' => 10,
        ]);

        $this->post(route('carrito.agregar', $producto->id))
            ->assertRedirect(route('carrito.index'));

        $this->get(route('carrito.index'))
            ->assertOk()
            ->assertSee('Mouse de prueba')
            ->assertSee('Q 59.90');
    }
}
