<?php

namespace Tests\Feature;

use App\Enums\EstadoSolicitud;
use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\PuntoRecepcion;
use App\Models\SolicitudRetiro;
use App\Models\SugerenciaPunto;
use App\Models\User;
use App\Notifications\EstadoSolicitudActualizado;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Errores encontrados al recorrer el sistema como usuario (12/12/2026).
 */
class ErroresDeLogicaTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    // --- 1. Precarga desde una sugerencia -------------------------------------

    public function test_abrir_una_sugerencia_no_contamina_otros_formularios(): void
    {
        $sugerencia = User::factory()->create()->sugerenciasPunto()->create([
            'nombre' => 'Plaza Sugerida',
            'direccion' => 'Calle Sugerida 9',
            'materiales' => 'Vidrio',
            'horarios' => 'Lunes: 08:00 - 12:00',
        ]);
        $punto = PuntoRecepcion::query()->firstOrFail();
        $this->assertInstanceOf(SugerenciaPunto::class, $sugerencia);

        $this->actingAs($this->admin);
        $this->get(route('admin.puntos-verdes.create', ['sugerencia' => $sugerencia->id]))
            ->assertOk()
            ->assertSee('value="Plaza Sugerida"', false)
            ->assertSee('value="Calle Sugerida 9"', false)
            ->assertSee('value="Lunes: 08:00 - 12:00"', false);

        $this->get(route('admin.puntos-verdes.edit', $punto))
            ->assertOk()
            ->assertSee('value="'.e($punto->nombre).'"', false)
            ->assertDontSee('Plaza Sugerida');
    }

    // --- 2. Punto con una categoría desactivada -------------------------------

    public function test_el_formulario_del_punto_conserva_su_categoria_desactivada(): void
    {
        $propia = CategoriaResiduo::factory()->create(['nombre' => 'Propia oculta', 'activo' => false]);
        CategoriaResiduo::factory()->create(['nombre' => 'Ajena oculta', 'activo' => false]);
        $punto = PuntoRecepcion::query()->firstOrFail();
        $punto->categorias()->attach($propia);

        $html = $this->actingAs($this->admin)
            ->get(route('admin.puntos-verdes.edit', $punto))
            ->assertOk()
            ->assertSee('Propia oculta')
            ->assertDontSee('Ajena oculta')
            ->getContent();

        $this->assertMatchesRegularExpression('/value="'.$propia->id.'"\s+checked/', $html);
    }

    // --- 3. Hora de Argentina -------------------------------------------------

    public function test_a_la_noche_se_puede_pedir_el_retiro_para_hoy(): void
    {
        // 23:30 del 12/12 en Formosa = 02:30 del 13/12 en UTC.
        $this->travelTo(CarbonImmutable::parse('2026-12-13 02:30:00', 'UTC'));
        $vecino = User::factory()->create();
        $material = Material::factory()->create(['user_id' => $vecino->id]);

        $this->actingAs($vecino)
            ->get(route('solicitudes.create'))
            ->assertSee('min="2026-12-12"', false);

        $this->post(route('solicitudes.store'), [
            'materiales' => [$material->id],
            'direccion' => 'Av. 25 de Mayo 845',
            'telefono_contacto' => '3704-458921',
            'fecha_preferida' => '2026-12-12',
            'franja_horaria' => 'tarde',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('solicitudes_retiro', 1);
    }

    public function test_la_base_guarda_el_instante_correcto(): void
    {
        $momento = CarbonImmutable::parse('2026-12-13 02:30:00', 'UTC');
        $this->travelTo($momento);

        $usuario = User::factory()->create();

        // UNIX_TIMESTAMP no depende de la zona: prueba que los registros viejos se leen bien.
        $guardado = DB::table('users')->where('id', $usuario->id)->selectRaw('UNIX_TIMESTAMP(created_at) as t')->value('t');
        $this->assertSame($momento->timestamp, (int) $guardado);
        $this->assertSame('12/12/2026 23:30', $usuario->fresh()->created_at->format('d/m/Y H:i'));
    }

    // --- 4. Reasignar un retiro en curso --------------------------------------

    public function test_el_admin_reasigna_un_retiro_en_curso(): void
    {
        Notification::fake();
        $anterior = User::factory()->recolector()->create(['name' => 'Carlos']);
        $nuevo = User::factory()->recolector()->create(['name' => 'Berta']);
        $solicitud = SolicitudRetiro::factory()->enProceso($anterior)->conMateriales(1)->create();

        $this->actingAs($this->admin)
            ->get(route('admin.solicitudes.index'))
            ->assertSee(route('admin.solicitudes.reasignar', $solicitud), false);

        $this->patch(route('admin.solicitudes.reasignar', $solicitud), ['recolector_id' => $nuevo->id])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $solicitud->refresh();
        $this->assertSame($nuevo->id, $solicitud->recolector_id);
        $this->assertSame(EstadoSolicitud::EnProceso, $solicitud->estado);
        $this->assertDatabaseHas('historial_estados', [
            'solicitud_id' => $solicitud->id,
            'user_id' => $this->admin->id,
            'estado_anterior' => 'en_proceso',
            'estado_nuevo' => 'en_proceso',
            'comentario' => 'Reasignada de Carlos a Berta',
        ]);

        Notification::assertSentTo([$solicitud->vecino, $nuevo, $anterior], EstadoSolicitudActualizado::class);
    }

    public function test_se_puede_reasignar_si_el_recolector_fue_desactivado(): void
    {
        $inactivo = User::factory()->recolector()->inactivo()->create();
        $nuevo = User::factory()->recolector()->create();
        $solicitud = SolicitudRetiro::factory()->enProceso($inactivo)->create();

        $this->actingAs($this->admin)
            ->patch(route('admin.solicitudes.reasignar', $solicitud), ['recolector_id' => $nuevo->id])
            ->assertSessionHasNoErrors();

        $this->assertSame($nuevo->id, $solicitud->fresh()->recolector_id);
    }

    public function test_no_se_reasigna_al_mismo_ni_fuera_de_proceso_ni_sin_permiso(): void
    {
        $actual = User::factory()->recolector()->create();
        $otro = User::factory()->recolector()->create();
        $enCurso = SolicitudRetiro::factory()->enProceso($actual)->create();
        $pendiente = SolicitudRetiro::factory()->create();

        $this->actingAs($this->admin);
        $this->patch(route('admin.solicitudes.reasignar', $enCurso), ['recolector_id' => $actual->id])
            ->assertSessionHasErrors('solicitud');
        $this->patch(route('admin.solicitudes.reasignar', $pendiente), ['recolector_id' => $otro->id])
            ->assertSessionHasErrors('solicitud');
        $this->assertNull($pendiente->fresh()->recolector_id);

        $this->actingAs($actual)
            ->patch(route('admin.solicitudes.reasignar', $enCurso), ['recolector_id' => $otro->id])
            ->assertForbidden();
        $this->assertSame($actual->id, $enCurso->fresh()->recolector_id);
    }

    // --- 5. Publicación con una categoría desactivada -------------------------

    public function test_se_edita_una_publicacion_cuya_categoria_fue_desactivada(): void
    {
        $vecino = User::factory()->create();
        $propia = CategoriaResiduo::factory()->create(['activo' => false]);
        $otraInactiva = CategoriaResiduo::factory()->create(['activo' => false]);
        $material = Material::factory()->create(['user_id' => $vecino->id, 'categoria_id' => $propia->id]);
        $datos = ['category_id' => $propia->id, 'descripcion' => 'Corregida', 'quantity' => 3, 'unit' => 'kg', 'direccion' => 'Calle 1'];

        $this->actingAs($vecino);
        $this->put(route('publications.update', $material), $datos)->assertSessionHasNoErrors();
        $this->assertSame('Corregida', $material->fresh()->descripcion);

        // Pasarse a otra desactivada, o publicar una nueva con ella, sigue prohibido.
        $this->put(route('publications.update', $material), [...$datos, 'category_id' => $otraInactiva->id])
            ->assertSessionHasErrors('category_id');
        $this->post(route('publications.store'), $datos)->assertSessionHasErrors('category_id');
    }
}
