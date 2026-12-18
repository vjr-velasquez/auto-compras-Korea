<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visitante_no_puede_crear_productos(): void
    {
        $this->get(route('productos.create'))->assertRedirect(route('login'));
        $this->post(route('productos.store'), [
            'nombre' => 'Producto sin cuenta',
            'categoria' => 'Pruebas',
            'precio' => '10.00',
            'stock' => 10,
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('productos', ['nombre' => 'Producto sin cuenta']);
        $this->get(route('productos.index'))->assertOk();
    }

    public function test_un_visitante_puede_registrarse(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Ana López',
            'email' => 'ANA@EJEMPLO.COM',
            'password' => 'claveSegura123',
            'password_confirmation' => 'claveSegura123',
        ])->assertRedirect(route('productos.index'));

        $this->assertAuthenticated();
        $user = User::where('email', 'ana@ejemplo.com')->firstOrFail();
        $this->assertTrue(Hash::check('claveSegura123', $user->password));
    }

    public function test_un_usuario_puede_iniciar_y_cerrar_sesion(): void
    {
        $user = User::factory()->create([
            'email' => 'usuario@ejemplo.com',
            'password' => 'claveSegura123',
        ]);

        $this->post(route('login.store'), [
            'email' => 'usuario@ejemplo.com',
            'password' => 'claveSegura123',
        ])->assertRedirect(route('productos.index'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('panel'))->assertForbidden();

        $this->post(route('logout'))->assertRedirect(route('productos.index'));
        $this->assertGuest();
        $this->get(route('panel'))->assertRedirect(route('login'));
    }

    public function test_credenciales_incorrectas_no_inician_sesion(): void
    {
        User::factory()->create(['email' => 'usuario@ejemplo.com']);

        $this->post(route('login.store'), [
            'email' => 'usuario@ejemplo.com',
            'password' => 'incorrecta',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
