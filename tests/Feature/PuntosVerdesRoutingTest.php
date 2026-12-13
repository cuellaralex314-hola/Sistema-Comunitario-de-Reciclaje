<?php

namespace Tests\Feature;

use App\Models\PuntoRecepcion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Mapa público de puntos verdes: ahora lee los puntos de la base (REC-32).
 */
class PuntosVerdesRoutingTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_legacy_reception_points_url_redirects_to_the_existing_page(): void
    {
        $this->get('/puntos-recepcion')
            ->assertRedirect(route('puntos-verdes.index'));
    }

    public function test_green_points_page_is_available(): void
    {
        $this->get(route('puntos-verdes.index'))
            ->assertOk()
            ->assertSee('Puntos Verdes de Reciclaje');
    }

    public function test_muestra_los_puntos_activos_cargados_por_el_admin(): void
    {
        PuntoRecepcion::factory()->create(['nombre' => 'Punto Nuevo del Admin', 'activo' => true]);
        PuntoRecepcion::factory()->create(['nombre' => 'Punto Dado de Baja', 'activo' => false]);

        $this->get(route('puntos-verdes.index'))
            ->assertOk()
            ->assertSee('Punto Nuevo del Admin')
            ->assertDontSee('Punto Dado de Baja');
    }

    public function test_point_status_is_calculated_from_the_formosa_day_and_time(): void
    {
        PuntoRecepcion::query()->delete();
        PuntoRecepcion::factory()->create(['nombre' => 'Abre lunes', 'horario' => 'Lunes a Viernes: 08:00 - 18:00 hs', 'activo' => true]);
        PuntoRecepcion::factory()->create(['nombre' => 'Abre tarde', 'horario' => 'Lunes a Domingos: 16:00 - 21:00 hs', 'activo' => true]);
        PuntoRecepcion::factory()->create(['nombre' => 'Sin formato', 'horario' => 'Consultar por teléfono', 'activo' => true]);

        // Lunes 30/11/2026 a las 08:15 en Formosa.
        $this->travelTo(now('America/Argentina/Cordoba')->setDate(2026, 11, 30)->setTime(8, 15));

        try {
            $content = $this->get(route('puntos-verdes.index'))->assertOk()->getContent();

            $this->assertSame(1, substr_count($content, 'Abierto'));
            $this->assertSame(1, substr_count($content, 'Cerrado'));
            $this->assertStringContainsString('Ver horario', $content);
        } finally {
            $this->travelBack();
        }
    }

    public function test_el_texto_del_punto_se_escapa(): void
    {
        PuntoRecepcion::factory()->create(['nombre' => '<script>alert(1)</script>', 'activo' => true]);

        $this->get(route('puntos-verdes.index'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_las_tarjetas_de_puntos_son_botones_usables_con_teclado(): void
    {
        PuntoRecepcion::query()->delete();
        PuntoRecepcion::factory()->create(['nombre' => 'Punto Teclado', 'activo' => true]);

        $content = $this->get(route('puntos-verdes.index'))->assertOk()->getContent();

        // Un <button> recibe el foco con Tab y se activa con Enter o Espacio; un <div> no.
        $this->assertMatchesRegularExpression('/<button type="button" data-map-point/', $content);
        $this->assertStringNotContainsString('<div data-map-point', $content);
    }
}
