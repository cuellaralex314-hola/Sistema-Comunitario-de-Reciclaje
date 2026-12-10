<?php

namespace Tests\Feature\Notificaciones;

use App\Models\SolicitudRetiro;
use App\Models\User;
use App\Notifications\EstadoSolicitudActualizado;
use App\Services\CambioEstadoSolicitudService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Avisos de cambio de estado de las solicitudes (REC-47 / T38).
 */
class NotificacionesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private CambioEstadoSolicitudService $estados;

    private User $admin;

    private User $recolector;

    protected function setUp(): void
    {
        parent::setUp();

        $this->estados = app(CambioEstadoSolicitudService::class);
        $this->admin = User::where('email', 'admin@reciclaje.test')->firstOrFail();
        $this->recolector = User::factory()->recolector()->create(['name' => 'Coop Norte']);
    }

    private function titulos(User $usuario): array
    {
        return $usuario->fresh()->notifications->pluck('data.titulo')->all();
    }

    public function test_una_solicitud_nueva_avisa_a_los_administradores(): void
    {
        $solicitud = SolicitudRetiro::factory()->create();

        $this->estados->registrarCreacion($solicitud, $solicitud->vecino);

        $this->assertSame(["Nueva solicitud de retiro #{$solicitud->id}"], $this->titulos($this->admin));
        $this->assertSame([], $this->titulos($solicitud->vecino));
    }

    public function test_asignar_avisa_al_vecino_y_al_recolector(): void
    {
        $solicitud = SolicitudRetiro::factory()->create();

        $this->estados->asignar($solicitud, $this->recolector, $this->admin);

        $this->assertSame(["Solicitud #{$solicitud->id} asignada"], $this->titulos($solicitud->vecino));
        $this->assertSame(["Te asignaron el retiro #{$solicitud->id}"], $this->titulos($this->recolector));
        $this->assertStringContainsString('Coop Norte', $solicitud->vecino->fresh()->notifications->first()->data['detalle']);
    }

    public function test_completar_avisa_al_vecino_con_los_kilos(): void
    {
        $solicitud = SolicitudRetiro::factory()->enProceso($this->recolector)->conMateriales(2)->create();
        [$a, $b] = $solicitud->materiales()->pluck('materiales.id')->all();

        $this->estados->completar($solicitud, [$a => 3.5, $b => 1.25], $this->recolector);

        $aviso = $solicitud->vecino->fresh()->notifications->first();
        $this->assertSame("Retiro #{$solicitud->id} completado", $aviso->data['titulo']);
        $this->assertStringContainsString('4,75 kg', $aviso->data['detalle']);
        // Quien completó no se avisa a sí mismo.
        $this->assertSame([], $this->titulos($this->recolector));
    }

    public function test_rechazar_avisa_al_vecino_con_el_motivo(): void
    {
        $solicitud = SolicitudRetiro::factory()->create();

        $this->estados->rechazar($solicitud, 'Fuera de la zona de cobertura', $this->admin);

        $aviso = $solicitud->vecino->fresh()->notifications->first();
        $this->assertSame('Motivo: Fuera de la zona de cobertura', $aviso->data['detalle']);
    }

    public function test_cancelar_no_le_avisa_a_nadie(): void
    {
        $solicitud = SolicitudRetiro::factory()->conMateriales(1)->create();

        $this->estados->cancelar($solicitud, $solicitud->vecino);

        $this->assertSame([], $this->titulos($solicitud->vecino));
        $this->assertSame([], $this->titulos($this->admin));
    }

    public function test_la_campana_muestra_las_notificaciones_reales_y_el_contador(): void
    {
        $solicitud = SolicitudRetiro::factory()->create();
        $this->estados->rechazar($solicitud, 'Dirección incompleta', $this->admin);

        $this->actingAs($solicitud->vecino)
            ->get('/')
            ->assertOk()
            ->assertSee("Solicitud #{$solicitud->id} rechazada")
            ->assertSee('1 nuevas')
            // Ya no aparecen los datos de ejemplo de la vista.
            ->assertDontSee('SOL-0101');
    }

    public function test_abrir_una_notificacion_la_marca_como_leida_y_redirige(): void
    {
        $vecino = User::factory()->create();
        $vecino->notify(new EstadoSolicitudActualizado(1, 'rechazada', 'Aviso', 'Detalle', route('vecino.inicio')));
        $id = $vecino->notifications()->value('id');

        $this->actingAs($vecino)
            ->get(route('notificaciones.abrir', $id))
            ->assertRedirect(route('vecino.inicio'));

        $this->assertNotNull($vecino->notifications()->first()->read_at);
    }

    public function test_no_se_puede_abrir_la_notificacion_de_otro(): void
    {
        $duenio = User::factory()->create();
        $duenio->notify(new EstadoSolicitudActualizado(1, 'rechazada', 'Aviso', 'Detalle', route('vecino.inicio')));
        $id = $duenio->notifications()->value('id');

        $this->actingAs(User::factory()->create())
            ->get(route('notificaciones.abrir', $id))
            ->assertNotFound();

        $this->assertNull($duenio->notifications()->first()->read_at);
    }

    public function test_marcar_todas_como_leidas(): void
    {
        $vecino = User::factory()->create();
        $vecino->notify(new EstadoSolicitudActualizado(1, 'en_proceso', 'A', 'a', route('vecino.inicio')));
        $vecino->notify(new EstadoSolicitudActualizado(2, 'rechazada', 'B', 'b', route('vecino.inicio')));

        $this->actingAs($vecino)
            ->from('/vecino')
            ->post(route('notificaciones.leer-todas'))
            ->assertRedirect('/vecino');

        $this->assertSame(0, $vecino->unreadNotifications()->count());
    }

    public function test_el_contador_incluye_las_no_leidas_que_no_se_listan(): void
    {
        $vecino = User::factory()->create();

        foreach (range(1, 12) as $i) {
            $vecino->notify(new EstadoSolicitudActualizado($i, 'rechazada', 'Aviso', 'Detalle', route('vecino.inicio')));
        }

        $this->actingAs($vecino)->get('/')->assertOk()->assertSee('12 nuevas');
    }

    public function test_la_campana_ofrece_marcar_todas_solo_si_hay_no_leidas(): void
    {
        $vecino = User::factory()->create();

        $this->actingAs($vecino)->get('/')->assertDontSee(route('notificaciones.leer-todas'));

        $vecino->notify(new EstadoSolicitudActualizado(1, 'rechazada', 'Aviso', 'Detalle', route('vecino.inicio')));

        $this->get('/')->assertSee(route('notificaciones.leer-todas'))->assertSee('Marcar todas como leídas');
    }

    public function test_un_invitado_no_ve_notificaciones(): void
    {
        $this->get(route('notificaciones.abrir', 'x'))->assertRedirect(route('login'));
    }
}
