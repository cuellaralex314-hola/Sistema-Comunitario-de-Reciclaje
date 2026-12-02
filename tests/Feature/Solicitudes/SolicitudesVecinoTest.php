<?php

namespace Tests\Feature\Solicitudes;

use App\Enums\EstadoSolicitud;
use App\Models\Material;
use App\Models\SolicitudRetiro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Solicitudes de retiro desde el lado del vecino (T36):
 * crear, ver "Mis solicitudes" y cancelar.
 */
class SolicitudesVecinoTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $vecino;

    protected function setUp(): void
    {
        parent::setUp();

        $this->vecino = User::factory()->create();
    }

    /** Datos válidos del formulario, con los materiales que se pasen. */
    private function datos(array $materiales, array $cambios = []): array
    {
        return array_merge([
            'materiales' => $materiales,
            'direccion' => 'Av. 25 de Mayo 845',
            'telefono_contacto' => '3704-458921',
            'fecha_preferida' => now()->addDays(2)->toDateString(),
            'franja_horaria' => 'mañana',
            'observaciones' => 'Bolsas en la entrada',
        ], $cambios);
    }

    // --- Formulario -----------------------------------------------------------

    public function test_el_formulario_muestra_solo_mis_materiales_disponibles(): void
    {
        Material::factory()->create(['user_id' => $this->vecino->id, 'descripcion' => 'Botellas mías']);
        Material::factory()->reservado()->create(['user_id' => $this->vecino->id, 'descripcion' => 'Cartón reservado']);
        Material::factory()->create(['descripcion' => 'Latas de otro vecino']);

        $this->actingAs($this->vecino)
            ->get(route('solicitudes.create'))
            ->assertOk()
            ->assertSee('Botellas mías')
            ->assertDontSee('Cartón reservado')
            ->assertDontSee('Latas de otro vecino');
    }

    public function test_sin_materiales_disponibles_invita_a_publicar(): void
    {
        $this->actingAs($this->vecino)
            ->get(route('solicitudes.create'))
            ->assertOk()
            ->assertSee('No tenés materiales disponibles');
    }

    public function test_un_recolector_no_puede_crear_solicitudes(): void
    {
        $this->actingAs(User::factory()->recolector()->create())
            ->get(route('solicitudes.create'))
            ->assertForbidden();
    }

    public function test_un_invitado_va_al_login(): void
    {
        $this->get(route('solicitudes.index'))->assertRedirect(route('login'));
        $this->get(route('solicitudes.create'))->assertRedirect(route('login'));
    }

    // --- Crear ----------------------------------------------------------------

    public function test_el_vecino_crea_una_solicitud_y_sus_materiales_quedan_reservados(): void
    {
        $materiales = Material::factory()->count(2)->create(['user_id' => $this->vecino->id]);

        $this->actingAs($this->vecino)
            ->post(route('solicitudes.store'), $this->datos($materiales->modelKeys()))
            ->assertRedirect(route('solicitudes.index'))
            ->assertSessionHas('status');

        $solicitud = SolicitudRetiro::query()->sole();

        $this->assertSame($this->vecino->id, (int) $solicitud->vecino_id);
        $this->assertSame(EstadoSolicitud::Pendiente, $solicitud->estado);
        $this->assertEqualsCanonicalizing($materiales->modelKeys(), $solicitud->materiales->modelKeys());

        foreach ($materiales as $material) {
            $this->assertSame(Material::RESERVADO, $material->fresh()->estado);
        }

        // Primer registro del historial (T32).
        $this->assertDatabaseHas('historial_estados', [
            'solicitud_id' => $solicitud->id,
            'estado_anterior' => null,
            'estado_nuevo' => 'pendiente',
        ]);
    }

    public function test_crear_una_solicitud_avisa_a_los_administradores(): void
    {
        $admin = User::factory()->admin()->create();
        $material = Material::factory()->create(['user_id' => $this->vecino->id]);

        $this->actingAs($this->vecino)
            ->post(route('solicitudes.store'), $this->datos([$material->id]));

        $this->assertSame(1, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_no_se_puede_pedir_el_material_de_otro_vecino(): void
    {
        $ajeno = Material::factory()->create();

        $this->actingAs($this->vecino)
            ->post(route('solicitudes.store'), $this->datos([$ajeno->id]))
            ->assertSessionHasErrors('materiales.0');

        $this->assertDatabaseCount('solicitudes_retiro', 0);
        $this->assertSame(Material::DISPONIBLE, $ajeno->fresh()->estado);
    }

    public function test_no_se_puede_pedir_un_material_ya_reservado(): void
    {
        $reservado = Material::factory()->reservado()->create(['user_id' => $this->vecino->id]);

        $this->actingAs($this->vecino)
            ->post(route('solicitudes.store'), $this->datos([$reservado->id]))
            ->assertSessionHasErrors('materiales.0');

        $this->assertDatabaseCount('solicitudes_retiro', 0);
    }

    public function test_valida_los_campos_obligatorios(): void
    {
        $this->actingAs($this->vecino)
            ->post(route('solicitudes.store'), [])
            ->assertSessionHasErrors(['materiales', 'direccion', 'telefono_contacto', 'fecha_preferida', 'franja_horaria']);
    }

    public function test_no_acepta_una_fecha_pasada_ni_una_franja_inventada(): void
    {
        $material = Material::factory()->create(['user_id' => $this->vecino->id]);

        $this->actingAs($this->vecino)
            ->post(route('solicitudes.store'), $this->datos([$material->id], [
                'fecha_preferida' => now()->subDay()->toDateString(),
                'franja_horaria' => 'noche',
            ]))
            ->assertSessionHasErrors(['fecha_preferida', 'franja_horaria']);
    }

    public function test_no_se_pueden_asignar_campos_del_sistema_desde_el_formulario(): void
    {
        $material = Material::factory()->create(['user_id' => $this->vecino->id]);
        $recolector = User::factory()->recolector()->create();

        $this->actingAs($this->vecino)->post(route('solicitudes.store'), $this->datos([$material->id], [
            'estado' => 'completada',
            'recolector_id' => $recolector->id,
            'vecino_id' => $recolector->id,
        ]));

        $solicitud = SolicitudRetiro::query()->sole();
        $this->assertSame(EstadoSolicitud::Pendiente, $solicitud->estado);
        $this->assertNull($solicitud->recolector_id);
        $this->assertSame($this->vecino->id, (int) $solicitud->vecino_id);
    }

    // --- Mis solicitudes ------------------------------------------------------

    public function test_el_vecino_ve_solo_sus_solicitudes(): void
    {
        SolicitudRetiro::factory()->conMateriales(1)->create(['vecino_id' => $this->vecino->id, 'direccion' => 'Calle Mía 100']);
        SolicitudRetiro::factory()->conMateriales(1)->create(['direccion' => 'Calle Ajena 200']);

        $this->actingAs($this->vecino)
            ->get(route('solicitudes.index'))
            ->assertOk()
            ->assertSee('Calle Mía 100')
            ->assertDontSee('Calle Ajena 200');
    }

    public function test_filtra_mis_solicitudes_por_estado(): void
    {
        SolicitudRetiro::factory()->create(['vecino_id' => $this->vecino->id, 'direccion' => 'Pendiente 1']);
        SolicitudRetiro::factory()->enProceso()->create(['vecino_id' => $this->vecino->id, 'direccion' => 'Asignada 2']);

        $this->actingAs($this->vecino)
            ->get(route('solicitudes.index', ['estado' => 'en_proceso']))
            ->assertOk()
            ->assertSee('Asignada 2')
            ->assertDontSee('Pendiente 1');
    }

    public function test_un_estado_inventado_en_el_filtro_da_error_de_validacion(): void
    {
        $this->actingAs($this->vecino)
            ->get(route('solicitudes.index', ['estado' => 'en_camino']))
            ->assertSessionHasErrors('estado');
    }

    // --- Cancelar -------------------------------------------------------------

    public function test_el_vecino_cancela_su_solicitud_pendiente_y_libera_los_materiales(): void
    {
        $solicitud = SolicitudRetiro::factory()->conMateriales(2)->create(['vecino_id' => $this->vecino->id]);

        $this->actingAs($this->vecino)
            ->patch(route('solicitudes.cancelar', $solicitud))
            ->assertRedirect(route('solicitudes.index'))
            ->assertSessionHas('status');

        $this->assertSame(EstadoSolicitud::Cancelada, $solicitud->fresh()->estado);

        foreach ($solicitud->materiales as $material) {
            $this->assertSame(Material::DISPONIBLE, $material->fresh()->estado);
        }
    }

    public function test_no_se_cancela_una_solicitud_ya_asignada(): void
    {
        $solicitud = SolicitudRetiro::factory()->enProceso()->conMateriales(1)->create(['vecino_id' => $this->vecino->id]);

        $this->actingAs($this->vecino)
            ->from(route('solicitudes.index'))
            ->patch(route('solicitudes.cancelar', $solicitud))
            ->assertRedirect(route('solicitudes.index'))
            ->assertSessionHasErrors('solicitud');

        $this->assertSame(EstadoSolicitud::EnProceso, $solicitud->fresh()->estado);
    }

    public function test_un_vecino_no_cancela_la_solicitud_de_otro(): void
    {
        $ajena = SolicitudRetiro::factory()->conMateriales(1)->create();

        $this->actingAs($this->vecino)
            ->patch(route('solicitudes.cancelar', $ajena))
            ->assertForbidden();

        $this->assertSame(EstadoSolicitud::Pendiente, $ajena->fresh()->estado);
    }
}
