<?php

namespace Tests\Feature\Admin;

use App\Models\SolicitudRetiro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Listado de solicitudes del administrador (T36 / T43).
 * Asignar y rechazar ya se prueban en RetirosRecolectorTest.
 */
class SolicitudesAdminTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_el_admin_ve_todas_las_solicitudes(): void
    {
        SolicitudRetiro::factory()->conMateriales(1)->create(['direccion' => 'Calle Uno 100']);
        SolicitudRetiro::factory()->conMateriales(1)->create(['direccion' => 'Calle Dos 200']);

        $this->actingAs($this->admin)
            ->get(route('admin.solicitudes.index'))
            ->assertOk()
            ->assertSee('Calle Uno 100')
            ->assertSee('Calle Dos 200');
    }

    public function test_muestra_los_recolectores_activos_para_asignar(): void
    {
        SolicitudRetiro::factory()->create();
        User::factory()->recolector()->create(['name' => 'Carlos Activo']);
        User::factory()->recolector()->inactivo()->create(['name' => 'Pedro Inactivo']);

        $this->actingAs($this->admin)
            ->get(route('admin.solicitudes.index'))
            ->assertOk()
            ->assertSee('Carlos Activo')
            ->assertDontSee('Pedro Inactivo');
    }

    public function test_filtra_por_estado(): void
    {
        SolicitudRetiro::factory()->create(['direccion' => 'Pendiente Uno']);
        SolicitudRetiro::factory()->enProceso()->create(['direccion' => 'En Proceso Dos']);

        $this->actingAs($this->admin)
            ->get(route('admin.solicitudes.index', ['estado' => 'pendiente']))
            ->assertOk()
            ->assertSee('Pendiente Uno')
            ->assertDontSee('En Proceso Dos');
    }

    public function test_busca_por_nombre_del_vecino_o_por_numero(): void
    {
        $sosa = User::factory()->create(['name' => 'Martina Sosa']);
        $buscada = SolicitudRetiro::factory()->create(['vecino_id' => $sosa->id, 'direccion' => 'Calle Buscada']);
        SolicitudRetiro::factory()->create(['direccion' => 'Calle Otra']);

        $this->actingAs($this->admin)
            ->get(route('admin.solicitudes.index', ['q' => 'Sosa']))
            ->assertSee('Calle Buscada')
            ->assertDontSee('Calle Otra');

        $this->actingAs($this->admin)
            ->get(route('admin.solicitudes.index', ['q' => 'SOL-'.str_pad($buscada->id, 4, '0', STR_PAD_LEFT)]))
            ->assertSee('Calle Buscada')
            ->assertDontSee('Calle Otra');
    }

    public function test_un_vecino_no_entra_al_listado_del_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.solicitudes.index'))
            ->assertForbidden();
    }

    public function test_un_recolector_no_entra_al_listado_del_admin(): void
    {
        $this->actingAs(User::factory()->recolector()->create())
            ->get(route('admin.solicitudes.index'))
            ->assertForbidden();
    }
}
