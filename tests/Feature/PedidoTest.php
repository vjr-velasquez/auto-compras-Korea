<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    use RefreshDatabase;

    public function test_cliente_confirma_pedido_y_ve_su_historial(): void
    {
        $cliente = User::factory()->create();
        $producto = Producto::create([
            'nombre' => 'Teclado de prueba', 'categoria' => 'Accesorios', 'precio' => 59.90, 'stock' => 5,
        ]);

        $this->post(route('carrito.agregar', $producto->id))->assertRedirect(route('carrito.index'));
        $this->post(route('pedidos.store'))->assertRedirect(route('login'));

        $this->actingAs($cliente);
        $this->post(route('pedidos.store'))->assertRedirect(route('pedidos.index'));

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 4]);
        $this->assertDatabaseHas('pedidos', ['user_id' => $cliente->id, 'total_centavos' => 5990, 'estado' => 'prueba']);
        $this->assertDatabaseHas('ventas', ['producto_id' => $producto->id, 'registrada_por' => $cliente->id, 'cantidad' => 1]);
        $this->assertEquals([], session('carrito', []));
        $this->get(route('pedidos.index'))->assertOk()->assertSee('Teclado de prueba')->assertSee('Q 59.90');
    }

    public function test_si_falta_stock_no_se_registra_un_pedido_parcial(): void
    {
        $primero = Producto::create(['nombre' => 'Primero', 'categoria' => 'Demo', 'precio' => 10, 'stock' => 2]);
        $segundo = Producto::create(['nombre' => 'Segundo', 'categoria' => 'Demo', 'precio' => 20, 'stock' => 1]);

        $this->actingAs(User::factory()->create())
            ->withSession(['carrito' => [$primero->id => 1, $segundo->id => 2]])
            ->post(route('pedidos.store'))
            ->assertRedirect(route('carrito.index'))
            ->assertSessionHasErrors('carrito');

        $this->assertDatabaseHas('productos', ['id' => $primero->id, 'stock' => 2]);
        $this->assertDatabaseHas('productos', ['id' => $segundo->id, 'stock' => 1]);
        $this->assertDatabaseCount('pedidos', 0);
        $this->assertDatabaseCount('ventas', 0);
    }

    public function test_cada_cliente_solo_ve_sus_pedidos(): void
    {
        $clienteA = User::factory()->create();
        $clienteB = User::factory()->create();
        Pedido::create(['user_id' => $clienteA->id, 'total_centavos' => 1000, 'estado' => 'prueba']);

        $this->actingAs($clienteB);
        $this->get(route('pedidos.index'))->assertOk()->assertSee('Todavía no has confirmado pedidos');
    }

    public function test_pedido_de_cliente_aparece_en_ranking_admin(): void
    {
        $cliente = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $producto = Producto::create(['nombre' => 'Mouse popular', 'categoria' => 'Demo', 'precio' => 25, 'stock' => 3]);

        $this->actingAs($cliente)
            ->withSession(['carrito' => [$producto->id => 2]])
            ->post(route('pedidos.store'))
            ->assertRedirect(route('pedidos.index'));

        $this->actingAs($admin);
        $this->get(route('panel'))->assertOk()->assertViewHas('masVendidos', function ($productos) {
            return $productos->count() === 1 && (int) $productos->first()->unidades_vendidas === 2;
        });
    }
}
