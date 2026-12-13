<?php

namespace Tests\Feature\Admin;

use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\SolicitudRetiro;
use App\Models\User;
use App\Services\CambioEstadoSolicitudService;
use App\Services\EstadisticasService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Consultas de estadísticas (REC-48 / T39).
 */
class EstadisticasTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private CambioEstadoSolicitudService $estados;

    private EstadisticasService $estadisticas;

    private User $admin;

    private User $recolector;

    protected function setUp(): void
    {
        parent::setUp();

        $this->estados = app(CambioEstadoSolicitudService::class);
        $this->estadisticas = app(EstadisticasService::class);
        $this->admin = User::where('email', 'admin@reciclaje.test')->firstOrFail();
        $this->recolector = User::factory()->recolector()->create();
    }

    /**
     * Crea una solicitud completada con un material de cada categoría indicada.
     *
     * @param  array<string, float>  $kgPorCategoria  [nombre de categoría => kg]
     */
    private function retiroCompletado(array $kgPorCategoria, ?User $vecino = null): SolicitudRetiro
    {
        $vecino ??= User::factory()->create();
        $solicitud = SolicitudRetiro::factory()->enProceso($this->recolector)->create(['vecino_id' => $vecino->id]);
        $pesos = [];

        foreach ($kgPorCategoria as $nombre => $kg) {
            $categoria = CategoriaResiduo::firstOrCreate(
                ['nombre' => $nombre],
                ['slug' => str($nombre)->slug(), 'color_hex' => '#22C55E'],
            );
            $material = Material::factory()->reservado()->create(['user_id' => $vecino->id, 'categoria_id' => $categoria->id]);
            $solicitud->materiales()->attach($material->id);
            $pesos[$material->id] = $kg;
        }

        return $this->estados->completar($solicitud, $pesos, $this->recolector);
    }

    public function test_suma_los_kilos_reales_por_categoria_de_mayor_a_menor(): void
    {
        $this->retiroCompletado(['Vidrio' => 2.5, 'Papel X' => 4]);
        $this->retiroCompletado(['Vidrio' => 3]);

        $datos = $this->estadisticas->resumen();

        $this->assertSame(['Vidrio', 'Papel X'], $datos['kg_por_categoria']['labels']);
        $this->assertEquals([5.5, 4.0], $datos['kg_por_categoria']['valores']);
        $this->assertEquals(9.5, $datos['kpis']['kg_reciclados']);
    }

    public function test_los_kilos_solo_cuentan_retiros_completados(): void
    {
        SolicitudRetiro::factory()->enProceso($this->recolector)->conMateriales(2)->create();

        $this->assertEquals(0.0, $this->estadisticas->resumen()['kpis']['kg_reciclados']);
    }

    public function test_cuenta_las_solicitudes_por_estado_incluidas_las_que_estan_en_cero(): void
    {
        SolicitudRetiro::factory()->count(2)->create();
        SolicitudRetiro::factory()->enProceso($this->recolector)->create();
        $this->retiroCompletado(['Vidrio' => 1]);

        $porEstado = $this->estadisticas->resumen()['por_estado'];

        $this->assertSame(['Pendiente', 'En proceso', 'Completada', 'Cancelada', 'Rechazada'], $porEstado['labels']);
        $this->assertSame([2, 1, 1, 0, 0], $porEstado['valores']);
    }

    public function test_calcula_vecinos_participantes_y_tasa_de_cumplimiento(): void
    {
        $laura = User::factory()->create();
        $this->retiroCompletado(['Vidrio' => 1], $laura);
        $this->retiroCompletado(['Vidrio' => 1], $laura);
        SolicitudRetiro::factory()->count(2)->create();

        $kpis = $this->estadisticas->resumen()['kpis'];

        $this->assertSame(4, $kpis['total_solicitudes']);
        $this->assertSame(2, $kpis['completadas']);
        $this->assertSame(50.0, $kpis['tasa_cumplimiento']);
        // Laura pidió dos veces pero cuenta una sola vez.
        $this->assertSame(3, $kpis['vecinos_participantes']);
    }

    public function test_sin_datos_no_divide_por_cero(): void
    {
        $kpis = $this->estadisticas->resumen()['kpis'];

        $this->assertSame(0, $kpis['total_solicitudes']);
        $this->assertSame(0.0, $kpis['tasa_cumplimiento']);
    }

    public function test_el_filtro_por_periodo_deja_afuera_lo_que_esta_fuera_de_rango(): void
    {
        $vieja = SolicitudRetiro::factory()->create();
        $vieja->forceFill(['created_at' => '2026-10-10 12:00:00'])->save();
        $nueva = SolicitudRetiro::factory()->create();
        $nueva->forceFill(['created_at' => '2026-11-20 12:00:00'])->save();

        $kpis = $this->estadisticas->resumen(
            CarbonImmutable::parse('2026-11-01'),
            CarbonImmutable::parse('2026-11-30'),
        )['kpis'];

        $this->assertSame(1, $kpis['total_solicitudes']);
    }

    public function test_la_evolucion_mensual_tiene_seis_meses_y_cuenta_los_completados(): void
    {
        $this->retiroCompletado(['Vidrio' => 1]);

        $evolucion = $this->estadisticas->resumen()['evolucion_mensual'];

        $this->assertCount(6, $evolucion['labels']);
        $this->assertSame(1, array_sum($evolucion['valores']));
        $this->assertSame(1, end($evolucion['valores']));
        $this->assertMatchesRegularExpression('/^[A-Z][a-z]{2} \d{4} a [A-Z][a-z]{2} \d{4}$/', $evolucion['rango']);
    }

    public function test_el_panel_aclara_el_rango_del_grafico_y_que_el_impacto_es_estimado(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.estadisticas', ['desde' => '2026-11-01', 'hasta' => '2026-11-30']))
            ->assertOk()
            ->assertSee('Jun 2026 a Nov 2026')
            ->assertSee('Estimación orientativa');
    }

    // --- Acceso y filtro por HTTP -------------------------------------------

    public function test_el_admin_ve_el_panel_con_datos_reales(): void
    {
        $this->retiroCompletado(['Vidrio' => 2.5]);

        $this->actingAs($this->admin)
            ->get(route('admin.estadisticas'))
            ->assertOk()
            ->assertViewHas('kpis', fn ($kpis) => $kpis['completadas'] === 1)
            ->assertSee('2,5 kg');
    }

    public function test_un_vecino_no_ve_las_estadisticas(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.estadisticas'))
            ->assertForbidden();
    }

    public function test_un_invitado_va_al_login(): void
    {
        $this->get(route('admin.estadisticas'))->assertRedirect(route('login'));
    }

    public function test_el_atajo_estadisticas_lleva_al_panel(): void
    {
        $this->get('/estadisticas')->assertRedirect('/admin/estadisticas');
    }

    public function test_hasta_no_puede_ser_anterior_a_desde(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.estadisticas', ['desde' => '2026-11-20', 'hasta' => '2026-11-01']))
            ->assertRedirect(route('admin.estadisticas'))
            ->assertSessionHasErrors('hasta');
    }

    public function test_se_puede_filtrar_con_una_sola_fecha(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.estadisticas', ['desde' => '2026-11-01', 'hasta' => '']))->assertOk()->assertSee('value="2026-11-01"', false);
        $this->get(route('admin.estadisticas', ['desde' => '', 'hasta' => '2026-11-20']))->assertOk()->assertSee('value="2026-11-20"', false);
    }

    public function test_el_panel_muestra_el_mensaje_de_error_del_filtro(): void
    {
        $this->actingAs($this->admin)
            ->followingRedirects()
            ->get(route('admin.estadisticas', ['desde' => '2026-11-20', 'hasta' => '2026-11-01']))
            ->assertOk()
            ->assertSee('no puede ser anterior a');
    }
}
