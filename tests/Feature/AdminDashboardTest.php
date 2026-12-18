<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_solo_el_administrador_puede_ver_panel_y_ajustar_existencias(): void
    {
        $producto = Producto::create([
            'nombre' => 'Monitor', 'categoria' => 'Pantallas', 'precio' => 500, 'stock' => 2,
        ]);

        $this->get(route('panel'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('panel'))->assertForbidden();
        $this->patch(route('admin.stock.update', $producto), ['stock' => 8])->assertForbidden();
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 2]);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('panel'))->assertOk();
        $this->patch(route('admin.stock.update', $producto), ['stock' => 8])
            ->assertRedirect(route('panel'));
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 8]);
    }

    public function test_panel_alerta_cuando_hay_menos_de_cinco_unidades(): void
    {
        Producto::create(['nombre' => 'Pocas unidades', 'categoria' => 'Demo', 'precio' => 10, 'stock' => 4]);
        Producto::create(['nombre' => 'Stock suficiente', 'categoria' => 'Demo', 'precio' => 10, 'stock' => 5]);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('panel'))->assertOk()->assertViewHas('alertas', function ($alertas) {
            return $alertas->count() === 1 && $alertas->first()->nombre === 'Pocas unidades';
        });
    }

    public function test_una_venta_de_prueba_descuenta_stock_y_aparece_en_el_ranking(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $producto = Producto::create([
            'nombre' => 'Teclado', 'categoria' => 'Accesorios', 'precio' => 99.90, 'stock' => 10,
        ]);

        $this->actingAs($admin);
        $this->post(route('admin.ventas.store'), [
            'producto_id' => $producto->id,
            'cantidad' => 4,
        ])->assertRedirect(route('panel'));

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 6]);
        $this->assertDatabaseHas('ventas', [
            'producto_id' => $producto->id, 'registrada_por' => $admin->id, 'cantidad' => 4,
        ]);
        $this->get(route('panel'))->assertOk()->assertViewHas('masVendidos', function ($productos) {
            return $productos->count() === 1
                && $productos->first()->nombre === 'Teclado'
                && (int) $productos->first()->unidades_vendidas === 4;
        });
    }

    public function test_no_se_puede_vender_mas_que_el_stock_disponible(): void
    {
        $producto = Producto::create([
            'nombre' => 'Cámara', 'categoria' => 'Foto', 'precio' => 200, 'stock' => 2,
        ]);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->post(route('admin.ventas.store'), [
            'producto_id' => $producto->id,
            'cantidad' => 3,
        ])->assertSessionHasErrors('cantidad');

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'stock' => 2]);
        $this->assertDatabaseCount('ventas', 0);
    }
}
