<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogoAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_puede_crear_producto_con_fotos(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post(route('productos.store'), [
            'nombre' => 'Mouse MX', 'categoria' => 'Accesorios',
            'marca' => 'Logitech', 'modelo' => 'MX Master 3S', 'serie' => 'MX-2026',
            'precio' => '299.90', 'stock' => 8,
            'fotos' => [self::imagen('frente.png'), self::imagen('lado.png')],
        ])->assertRedirect(route('productos.index'));

        $producto = Producto::where('nombre', 'Mouse MX')->firstOrFail();
        $this->assertSame('Logitech', $producto->marca);
        $this->assertCount(2, $producto->fotos);
        Storage::disk('public')->assertExists($producto->fotos->pluck('ruta')->all());
        $this->get(route('productos.index'))->assertOk()->assertSee('data-carousel-next', false);
    }

    public function test_admin_puede_editar_producto_y_quitar_foto(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $producto = Producto::create(['nombre' => 'Mouse', 'categoria' => 'Accesorios', 'precio' => 100, 'stock' => 3]);
        $ruta = self::imagen('foto.png')->store('productos/'.$producto->id, 'public');
        $foto = $producto->fotos()->create(['ruta' => $ruta, 'orden' => 0]);

        $this->put(route('productos.update', $producto), [
            'nombre' => 'Mouse nuevo', 'categoria' => 'Accesorios',
            'marca' => 'Logitech', 'modelo' => 'M1', 'serie' => 'SER-01',
            'precio' => '120.00', 'stock' => 4,
            'eliminar_fotos' => [$foto->id],
        ])->assertRedirect(route('panel'));

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => 'Mouse nuevo', 'modelo' => 'M1']);
        $this->assertDatabaseMissing('producto_fotos', ['id' => $foto->id]);
        Storage::disk('public')->assertMissing($ruta);
    }

    public function test_busqueda_y_filtros_encuentran_marca_modelo_y_serie(): void
    {
        Producto::create(['nombre' => 'Mouse', 'categoria' => 'Accesorios', 'marca' => 'Logitech', 'modelo' => 'MX 3S', 'serie' => 'ABC123', 'precio' => 100, 'stock' => 2]);
        Producto::create(['nombre' => 'Teclado', 'categoria' => 'Accesorios', 'marca' => 'Keychron', 'modelo' => 'K8', 'serie' => 'XYZ999', 'precio' => 150, 'stock' => 3]);

        foreach (['Logitech', 'MX 3S', 'ABC123'] as $busqueda) {
            $this->get(route('productos.index', ['buscar' => $busqueda]))
                ->assertOk()->assertSee('Mouse')->assertDontSee('Teclado');
        }

        $this->get(route('productos.index', ['categoria' => 'Accesorios', 'marca' => 'Keychron']))
            ->assertOk()->assertSee('Teclado')->assertDontSee('Mouse');
    }

    public function test_eliminar_producto_lo_archiva_y_conserva_ventas(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $producto = Producto::create(['nombre' => 'Cámara', 'categoria' => 'Foto', 'precio' => 500, 'stock' => 2]);
        Venta::create(['producto_id' => $producto->id, 'registrada_por' => $admin->id, 'cantidad' => 1, 'precio_unitario' => 500]);

        $this->actingAs($admin);
        $this->delete(route('productos.destroy', $producto))->assertRedirect(route('panel'));

        $this->assertSoftDeleted($producto);
        $this->assertDatabaseHas('ventas', ['producto_id' => $producto->id, 'cantidad' => 1]);
        $this->get(route('productos.index'))->assertOk()->assertDontSee('Cámara');
        $this->get(route('panel'))->assertOk()->assertSee('Cámara')->assertSee('archivado');
    }

    public function test_usuario_normal_no_puede_editar_ni_eliminar(): void
    {
        $producto = Producto::create(['nombre' => 'Mouse', 'categoria' => 'Accesorios', 'precio' => 100, 'stock' => 2]);
        $this->actingAs(User::factory()->create());
        $this->get(route('productos.edit', $producto))->assertForbidden();
        $this->put(route('productos.update', $producto), [])->assertForbidden();
        $this->delete(route('productos.destroy', $producto))->assertForbidden();
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => 'Mouse']);
    }

    private static function imagen(string $nombre): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($nombre, $png);
    }
}
