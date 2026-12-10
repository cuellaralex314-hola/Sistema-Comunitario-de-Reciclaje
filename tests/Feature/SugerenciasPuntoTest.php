<?php

namespace Tests\Feature;

use App\Models\SugerenciaPunto;
use App\Models\User;
use App\Notifications\SugerenciaPuntoRecibida;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Sugerencias de puntos verdes: se guardan y se avisa a los admins.
 */
class SugerenciasPuntoTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private array $datos = [
        'nombre' => 'Club Barrio Norte',
        'direccion' => 'Av. 25 de Mayo 450',
        'materiales' => 'Plásticos, cartón',
        'horarios' => 'Lunes a viernes 8 a 18',
    ];

    public function test_un_visitante_no_puede_enviar_sugerencias(): void
    {
        $this->postJson(route('puntos-verdes.sugerencias.store'), $this->datos)->assertUnauthorized();
        $this->assertDatabaseCount('sugerencias_punto', 0);
    }

    public function test_un_vecino_envia_una_sugerencia_y_se_avisa_a_los_admins(): void
    {
        Notification::fake();
        $vecino = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $adminInactivo = User::factory()->admin()->inactivo()->create();
        $otroVecino = User::factory()->create();

        $this->actingAs($vecino)
            ->postJson(route('puntos-verdes.sugerencias.store'), $this->datos)
            ->assertCreated()
            ->assertJsonStructure(['mensaje']);

        $this->assertDatabaseHas('sugerencias_punto', [
            'user_id' => $vecino->id,
            'nombre' => 'Club Barrio Norte',
            'estado' => SugerenciaPunto::PENDIENTE,
        ]);

        Notification::assertSentTo($admin, SugerenciaPuntoRecibida::class);
        Notification::assertNotSentTo([$adminInactivo, $otroVecino, $vecino], SugerenciaPuntoRecibida::class);
    }

    public function test_la_notificacion_queda_en_la_campana_del_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs(User::factory()->create())
            ->postJson(route('puntos-verdes.sugerencias.store'), $this->datos)
            ->assertCreated();

        $aviso = $admin->notifications()->firstOrFail();
        $this->assertSame('Nueva sugerencia de punto verde', $aviso->data['titulo']);
        $this->assertSame(route('admin.sugerencias.index'), $aviso->data['url']);
    }

    public function test_valida_los_campos_obligatorios(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('puntos-verdes.sugerencias.store'), ['horarios' => 'x'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre', 'direccion', 'materiales']);
    }

    public function test_el_admin_ve_las_sugerencias_y_cambia_su_estado(): void
    {
        $admin = User::factory()->admin()->create();
        $sugerencia = User::factory()->create()->sugerenciasPunto()->create($this->datos);

        $this->actingAs($admin)
            ->get(route('admin.sugerencias.index'))
            ->assertOk()
            ->assertSee('Club Barrio Norte');

        $this->actingAs($admin)
            ->patch(route('admin.sugerencias.estado', $sugerencia), ['estado' => SugerenciaPunto::REVISADA])
            ->assertRedirect();

        $sugerencia->refresh();
        $this->assertSame(SugerenciaPunto::REVISADA, $sugerencia->estado);
        $this->assertNotNull($sugerencia->revisada_at);
    }

    public function test_un_vecino_no_entra_a_la_bandeja_de_sugerencias(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.sugerencias.index'))
            ->assertForbidden();
    }

    public function test_crear_punto_desde_una_sugerencia_precarga_los_datos(): void
    {
        $sugerencia = User::factory()->create()->sugerenciasPunto()->create($this->datos);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.puntos-verdes.create', ['sugerencia' => $sugerencia->id]))
            ->assertOk()
            ->assertSee('value="Club Barrio Norte"', false)
            ->assertSee('Plásticos, cartón');
    }
}
