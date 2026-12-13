<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Cambio de la contraseña propia y restablecimiento por el administrador.
 */
class ContrasenaTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function sesionAbierta(User $usuario, string $id): void
    {
        DB::table('sessions')->insert(['id' => $id, 'user_id' => $usuario->id, 'payload' => '', 'last_activity' => time()]);
    }

    public function test_un_invitado_no_entra(): void
    {
        $this->get(route('cuenta.edit'))->assertRedirect(route('login'));
    }

    public function test_cada_rol_puede_cambiar_su_contrasena(): void
    {
        foreach ([User::factory()->create(), User::factory()->recolector()->create(), User::factory()->admin()->create()] as $usuario) {
            $this->actingAs($usuario)->get(route('cuenta.edit'))->assertOk()->assertSee('Cambiar contraseña');

            $this->put(route('cuenta.password'), [
                'current_password' => 'password',
                'password' => 'Nueva-clave-1',
                'password_confirmation' => 'Nueva-clave-1',
            ])->assertRedirect(route('cuenta.edit'))->assertSessionHasNoErrors();

            $this->assertTrue(Hash::check('Nueva-clave-1', $usuario->fresh()->password));
            $this->assertAuthenticatedAs($usuario);
        }
    }

    public function test_cambiarla_cierra_las_otras_sesiones_y_el_recordarme(): void
    {
        config(['session.driver' => 'database']);
        $usuario = User::factory()->create(['remember_token' => 'viejo']);
        $otro = User::factory()->create();
        $this->sesionAbierta($usuario, 'otro-dispositivo');
        $this->sesionAbierta($otro, 'ajena');

        $this->actingAs($usuario)->put(route('cuenta.password'), [
            'current_password' => 'password',
            'password' => 'Nueva-clave-1',
            'password_confirmation' => 'Nueva-clave-1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('sessions', ['id' => 'otro-dispositivo']);
        $this->assertDatabaseHas('sessions', ['id' => 'ajena']);
        $this->assertNotSame('viejo', $usuario->fresh()->remember_token);
    }

    public function test_valida_la_actual_la_confirmacion_y_que_sea_distinta(): void
    {
        $usuario = User::factory()->create();
        $this->actingAs($usuario);

        $this->put(route('cuenta.password'), ['current_password' => 'mal', 'password' => 'Nueva-clave-1', 'password_confirmation' => 'Nueva-clave-1'])
            ->assertSessionHasErrors(['current_password' => 'La contraseña actual no es correcta.']);
        $this->put(route('cuenta.password'), ['current_password' => 'password', 'password' => 'Nueva-clave-1', 'password_confirmation' => 'otra'])
            ->assertSessionHasErrors('password');
        $this->put(route('cuenta.password'), ['current_password' => 'password', 'password' => 'password', 'password_confirmation' => 'password'])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $usuario->fresh()->password));
    }

    public function test_el_admin_restablece_la_contrasena_de_un_usuario(): void
    {
        config(['session.driver' => 'database']);
        $vecino = User::factory()->create();
        $this->sesionAbierta($vecino, 'sesion-vecino');

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.usuarios.contrasena', $vecino))
            ->assertSessionHas('contrasena_temporal');

        $temporal = session('contrasena_temporal')['clave'];
        $this->assertTrue(Hash::check($temporal, $vecino->fresh()->password));
        $this->assertDatabaseMissing('sessions', ['id' => 'sesion-vecino']);

        $this->get(route('admin.usuarios.index'))->assertSee($temporal);
        // Se muestra una sola vez.
        $this->get(route('admin.usuarios.index'))->assertDontSee($temporal);
    }

    public function test_el_admin_no_se_la_restablece_a_si_mismo_ni_lo_hace_otro_rol(): void
    {
        $admin = User::factory()->admin()->create();
        $vecino = User::factory()->create();

        $this->actingAs($admin)->patch(route('admin.usuarios.contrasena', $admin))->assertSessionHas('error');
        $this->assertTrue(Hash::check('password', $admin->fresh()->password));

        foreach ([User::factory()->create(), User::factory()->recolector()->create()] as $otro) {
            $this->actingAs($otro)->patch(route('admin.usuarios.contrasena', $vecino))->assertForbidden();
        }
        $this->assertTrue(Hash::check('password', $vecino->fresh()->password));
    }
}
