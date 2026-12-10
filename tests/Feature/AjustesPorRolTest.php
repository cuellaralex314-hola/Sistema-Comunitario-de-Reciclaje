<?php

namespace Tests\Feature;

use App\Enums\EstadoSolicitud;
use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\PuntoRecepcion;
use App\Models\SolicitudRetiro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Botones según el rol, reactivar puntos verdes y filtros por estado.
 */
class AjustesPorRolTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    // --- El admin no publica ------------------------------------------------

    public function test_el_admin_no_ve_publicaciones_ni_pedir_retiro(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('publications.index'))
            ->assertDontSee(route('solicitudes.create'));
    }

    public function test_el_vecino_sigue_viendo_publicaciones_y_pedir_retiro(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('publications.index'))
            ->assertSee(route('solicitudes.create'));
    }

    // --- Activar punto verde ------------------------------------------------

    public function test_el_admin_reactiva_un_punto_inactivo(): void
    {
        $punto = PuntoRecepcion::factory()->create(['activo' => false]);
        $punto->categorias()->sync([CategoriaResiduo::factory()->create()->id]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.puntos-verdes.index'))
            ->assertSee(route('admin.puntos-verdes.activar', $punto));

        $this->actingAs($admin)
            ->patch(route('admin.puntos-verdes.activar', $punto))
            ->assertRedirect(route('admin.puntos-verdes.index'));

        $this->assertTrue($punto->fresh()->activo);
    }

    public function test_un_vecino_no_puede_activar_puntos(): void
    {
        $punto = PuntoRecepcion::factory()->create(['activo' => false]);

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.puntos-verdes.activar', $punto))
            ->assertForbidden();

        $this->assertFalse($punto->fresh()->activo);
    }

    // --- Filtro de publicaciones canceladas ----------------------------------

    public function test_el_vecino_filtra_sus_publicaciones_canceladas(): void
    {
        $vecino = User::factory()->create();
        Material::factory()->create(['user_id' => $vecino->id, 'descripcion' => 'Botellas vigentes']);
        Material::factory()->create(['user_id' => $vecino->id, 'descripcion' => 'Cartones dados de baja', 'estado' => Material::CANCELADO]);

        $this->actingAs($vecino)
            ->get(route('publications.index', ['estado' => 'cancelado']))
            ->assertOk()
            ->assertSee('Cartones dados de baja')
            ->assertDontSee('Botellas vigentes');
    }

    // --- Filtro del recolector ------------------------------------------------

    public function test_el_recolector_filtra_sus_retiros_por_estado(): void
    {
        $recolector = User::factory()->recolector()->create();
        SolicitudRetiro::factory()->enProceso($recolector)->create(['direccion' => 'Calle En Curso 1']);
        SolicitudRetiro::factory()->enProceso($recolector)->create([
            'direccion' => 'Calle Rechazada 2',
            'estado' => EstadoSolicitud::Rechazada,
        ]);

        $this->actingAs($recolector)
            ->get(route('recolector.retiros.index', ['estado' => 'rechazada']))
            ->assertOk()
            ->assertSee('Calle Rechazada 2')
            ->assertDontSee('Calle En Curso 1');
    }

    public function test_el_filtro_del_recolector_rechaza_estados_invalidos(): void
    {
        $this->actingAs(User::factory()->recolector()->create())
            ->get(route('recolector.retiros.index', ['estado' => 'pendiente']))
            ->assertSessionHasErrors('estado');
    }
}
