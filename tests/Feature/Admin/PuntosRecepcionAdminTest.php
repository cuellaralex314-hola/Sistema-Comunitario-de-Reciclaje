<?php

namespace Tests\Feature\Admin;

use App\Models\CategoriaResiduo;
use App\Models\PuntoRecepcion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PuntosRecepcionAdminTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_un_visitante_es_enviado_al_login(): void
    {
        $this->get(route('admin.puntos-verdes.index'))
            ->assertRedirect(route('login'));
    }

    public function test_un_vecino_recibe_prohibido_al_entrar_al_listado(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.puntos-verdes.index'))
            ->assertForbidden();
    }

    public function test_el_admin_ve_el_listado_de_puntos(): void
    {
        $punto = $this->crearPunto('Punto de prueba');

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.puntos-verdes.index'))
            ->assertOk()
            ->assertSee('Punto de prueba')
            ->assertSee($punto->direccion);
    }

    public function test_el_listado_muestra_las_categorias_aceptadas(): void
    {
        $categoria = CategoriaResiduo::factory()->create(['nombre' => 'Cartón visible']);
        $this->crearPunto('Punto con categoría', [$categoria->id]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.puntos-verdes.index'))
            ->assertOk()
            ->assertSee('Cartón visible');
    }

    public function test_el_admin_crea_un_punto_valido(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.puntos-verdes.store'), $this->datosPunto(['activo' => false]))
            ->assertRedirect(route('admin.puntos-verdes.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('puntos_recepcion', [
            'nombre' => 'Punto nuevo',
            'direccion' => 'Calle de prueba 123',
            'activo' => true,
        ]);
    }

    public function test_al_crear_se_sincronizan_las_categorias(): void
    {
        $categoriaA = CategoriaResiduo::factory()->create();
        $categoriaB = CategoriaResiduo::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.puntos-verdes.store'), $this->datosPunto([
                'categorias' => [$categoriaA->id, $categoriaB->id],
            ]))
            ->assertRedirect(route('admin.puntos-verdes.index'));

        $punto = PuntoRecepcion::where('nombre', 'Punto nuevo')->firstOrFail();
        $this->assertEqualsCanonicalizing(
            [$categoriaA->id, $categoriaB->id],
            $punto->categorias()->pluck('categorias_residuo.id')->all(),
        );
    }

    public function test_el_nombre_es_obligatorio(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.puntos-verdes.store'), $this->datosPunto(['nombre' => '']))
            ->assertSessionHasErrors('nombre');
    }

    public function test_la_direccion_es_obligatoria(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.puntos-verdes.store'), $this->datosPunto(['direccion' => '']))
            ->assertSessionHasErrors('direccion');
    }

    public function test_rechaza_una_latitud_fuera_de_rango(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.puntos-verdes.store'), $this->datosPunto(['latitud' => 90.01]))
            ->assertSessionHasErrors('latitud');
    }

    public function test_rechaza_una_longitud_fuera_de_rango(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.puntos-verdes.store'), $this->datosPunto(['longitud' => -180.01]))
            ->assertSessionHasErrors('longitud');
    }

    public function test_rechaza_una_categoria_inexistente(): void
    {
        // Un id fijo muy alto: max('id') + 1 chocaba con la categoría que crea datosPunto().
        $categoriaIdInexistente = 999999;

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.puntos-verdes.store'), $this->datosPunto([
                'categorias' => [$categoriaIdInexistente],
            ]))
            ->assertSessionHasErrors('categorias.0');
    }

    public function test_rechaza_categorias_duplicadas(): void
    {
        $categoria = CategoriaResiduo::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.puntos-verdes.store'), $this->datosPunto([
                'categorias' => [$categoria->id, $categoria->id],
            ]))
            ->assertSessionHasErrors('categorias.1');
    }

    public function test_el_admin_actualiza_un_punto(): void
    {
        $punto = $this->crearPunto('Nombre anterior');

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.puntos-verdes.update', $punto), $this->datosPunto([
                'nombre' => 'Nombre actualizado',
            ]))
            ->assertRedirect(route('admin.puntos-verdes.index'))
            ->assertSessionHas('status');

        $this->assertSame('Nombre actualizado', $punto->fresh()->nombre);
    }

    public function test_update_sincroniza_y_elimina_asociaciones_no_seleccionadas(): void
    {
        $categoriaA = CategoriaResiduo::factory()->create();
        $categoriaB = CategoriaResiduo::factory()->create();
        $punto = $this->crearPunto('Punto para sincronizar', [$categoriaA->id, $categoriaB->id]);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.puntos-verdes.update', $punto), $this->datosPunto([
                'categorias' => [$categoriaB->id],
            ]))
            ->assertRedirect(route('admin.puntos-verdes.index'));

        $this->assertSame([$categoriaB->id], $punto->fresh()->categorias()->pluck('categorias_residuo.id')->all());
    }

    public function test_el_admin_desactiva_sin_borrar_el_punto(): void
    {
        $punto = $this->crearPunto('Punto a desactivar');
        $puntoId = $punto->id;
        $countAntes = PuntoRecepcion::count();

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.puntos-verdes.destroy', $punto))
            ->assertRedirect(route('admin.puntos-verdes.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseCount('puntos_recepcion', $countAntes);
        $this->assertDatabaseHas('puntos_recepcion', [
            'id' => $puntoId,
            'activo' => false,
        ]);
        $this->assertFalse($punto->fresh()->activo);
    }

    public function test_ignora_campos_no_autorizados_en_la_actualizacion(): void
    {
        $punto = $this->crearPunto('Punto original');
        $otroPunto = $this->crearPunto('Otro punto');

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.puntos-verdes.update', $punto), $this->datosPunto([
                'nombre' => 'Punto actualizado',
                'id' => $otroPunto->id,
                'created_by' => 12345,
            ]))
            ->assertRedirect(route('admin.puntos-verdes.index'));

        $this->assertSame('Punto actualizado', $punto->fresh()->nombre);
        $this->assertSame('Otro punto', $otroPunto->fresh()->nombre);
    }

    private function datosPunto(array $overrides = []): array
    {
        $categoria = CategoriaResiduo::factory()->create();

        return array_merge([
            'nombre' => 'Punto nuevo',
            'direccion' => 'Calle de prueba 123',
            'latitud' => '-26.1849000',
            'longitud' => '-58.1731000',
            'horario' => 'Lunes a viernes',
            'telefono' => '3704000000',
            'categorias' => [$categoria->id],
        ], $overrides);
    }

    private function crearPunto(string $nombre, array $categoriaIds = []): PuntoRecepcion
    {
        $punto = PuntoRecepcion::create([
            'nombre' => $nombre,
            'direccion' => 'Dirección de prueba',
            'latitud' => '-26.1849000',
            'longitud' => '-58.1731000',
            'activo' => true,
        ]);

        if ($categoriaIds === []) {
            $categoriaIds = [CategoriaResiduo::factory()->create()->id];
        }

        $punto->categorias()->sync($categoriaIds);

        return $punto;
    }
}
