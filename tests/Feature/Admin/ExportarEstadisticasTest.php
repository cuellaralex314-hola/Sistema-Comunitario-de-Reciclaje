<?php

namespace Tests\Feature\Admin;

use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\SolicitudRetiro;
use App\Models\User;
use App\Services\CambioEstadoSolicitudService;
use App\Services\EstadisticasService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Impacto ambiental (CO₂) y descargas CSV / PDF de estadísticas.
 */
class ExportarEstadisticasTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    /** @param  array<string, array{float, float|null}>  $categorias  [nombre => [kg, factor]] */
    private function retiroCompletado(array $categorias): void
    {
        $recolector = User::factory()->recolector()->create();
        $vecino = User::factory()->create();
        $solicitud = SolicitudRetiro::factory()->enProceso($recolector)->create(['vecino_id' => $vecino->id]);
        $pesos = [];

        foreach ($categorias as $nombre => [$kg, $factor]) {
            $categoria = CategoriaResiduo::factory()->create(['nombre' => $nombre, 'factor_co2_kg' => $factor]);
            $material = Material::factory()->reservado()->create(['user_id' => $vecino->id, 'categoria_id' => $categoria->id]);
            $solicitud->materiales()->attach($material->id);
            $pesos[$material->id] = $kg;
        }

        app(CambioEstadoSolicitudService::class)->completar($solicitud, $pesos, $recolector);
    }

    public function test_calcula_el_co2_evitado_por_categoria(): void
    {
        $this->retiroCompletado(['Metal X' => [10, 4.0], 'Papel X' => [5, 0.9], 'Sin factor' => [3, null]]);

        $impacto = app(EstadisticasService::class)->impacto();

        $this->assertEquals(44.5, $impacto['co2_total']);
        $this->assertSame('Metal X', $impacto['por_categoria'][0]['nombre']);
        $this->assertEquals(40.0, $impacto['por_categoria'][0]['co2']);
        $this->assertEquals(0.0, collect($impacto['por_categoria'])->firstWhere('nombre', 'Sin factor')['co2']);
        $this->assertEquals(round(44.5 / EstadisticasService::CO2_ARBOL_ANIO_KG, 1), $impacto['arboles']);
    }

    public function test_la_pantalla_muestra_el_impacto_y_los_botones_de_descarga(): void
    {
        $this->retiroCompletado(['Metal X' => [10, 4.0]]);

        $this->actingAs($this->admin)
            ->get(route('admin.estadisticas'))
            ->assertOk()
            ->assertSee('40,0 kg de CO₂ evitados')
            ->assertSee(route('admin.estadisticas.csv'))
            ->assertSee(route('admin.estadisticas.pdf'));
    }

    public function test_el_admin_descarga_el_csv(): void
    {
        $this->retiroCompletado(['Metal X' => [10, 4.0]]);

        $respuesta = $this->actingAs($this->admin)->get(route('admin.estadisticas.csv'));

        $respuesta->assertOk()
            ->assertDownload('estadisticas-reciclaje.csv');
        $contenido = $respuesta->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $contenido);
        $this->assertStringContainsString('"Metal X";10,00;4,00;40,00', $contenido);
        $this->assertStringContainsString('"CO₂ evitado (kg)";40,00', $contenido);
    }

    public function test_el_csv_respeta_el_periodo_en_el_nombre(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.estadisticas.csv', ['desde' => '2026-01-01', 'hasta' => '2026-06-30']))
            ->assertOk()
            ->assertDownload('estadisticas-reciclaje-2026-01-01_a_2026-06-30.csv');
    }

    public function test_el_admin_descarga_el_pdf(): void
    {
        $this->retiroCompletado(['Metal X' => [10, 4.0]]);

        $respuesta = $this->actingAs($this->admin)->get(route('admin.estadisticas.pdf'));

        $respuesta->assertOk()->assertDownload('estadisticas-reciclaje.pdf');
        $this->assertStringStartsWith('%PDF', $respuesta->getContent());
    }

    public function test_un_vecino_no_puede_descargar(): void
    {
        $vecino = User::factory()->create();

        $this->actingAs($vecino)->get(route('admin.estadisticas.csv'))->assertForbidden();
        $this->actingAs($vecino)->get(route('admin.estadisticas.pdf'))->assertForbidden();
    }
}
