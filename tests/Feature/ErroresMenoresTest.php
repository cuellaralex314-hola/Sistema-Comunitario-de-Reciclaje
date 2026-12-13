<?php

namespace Tests\Feature;

use App\Enums\EstadoSolicitud;
use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\SolicitudRetiro;
use App\Models\SugerenciaPunto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Errores menores encontrados al recorrer el sistema como usuario (12/12/2026).
 */
class ErroresMenoresTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    // --- Mensajes en español --------------------------------------------------

    public function test_los_errores_de_validacion_salen_en_espaniol(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('publications.store'), ['quantity' => 0, 'unit' => 'litros'])
            ->assertSessionHasErrors([
                'quantity' => 'El campo cantidad tiene que ser mayor que 0.',
                'unit' => 'El valor elegido en unidad no es válido.',
                'descripcion' => 'El campo descripción es obligatorio.',
            ]);
    }

    // --- Peso del retiro --------------------------------------------------------

    private function completar(array $pesos): SolicitudRetiro
    {
        $recolector = User::factory()->recolector()->create();
        $solicitud = SolicitudRetiro::factory()->enProceso($recolector)->conMateriales(count($pesos))->create();
        $ids = $solicitud->materiales()->pluck('materiales.id')->all();

        $this->actingAs($recolector)
            ->patch(route('recolector.retiros.completar', $solicitud), ['pesos' => array_combine($ids, $pesos)]);

        return $solicitud->fresh();
    }

    public function test_el_peso_acepta_coma_decimal(): void
    {
        $solicitud = $this->completar(['2,5', '1.234,75']);

        $this->assertSame(EstadoSolicitud::Completada, $solicitud->estado);
        $this->assertEqualsCanonicalizing(
            [2.5, 1234.75],
            $solicitud->materiales->map(fn ($m) => (float) $m->pivot->peso_real_kg)->all(),
        );
    }

    public function test_no_se_completa_un_retiro_con_cero_kilos(): void
    {
        $this->assertSame(EstadoSolicitud::EnProceso, $this->completar(['0', '0,00'])->estado);
        $this->followRedirects($this->get(route('recolector.retiros.index')))->assertSee('no se puede completar un retiro con 0 kg');
    }

    public function test_un_material_puede_pesar_cero_si_otro_se_retiro(): void
    {
        $this->assertSame(EstadoSolicitud::Completada, $this->completar(['0', '3'])->estado);
    }

    // --- Ubicación en el mapa ---------------------------------------------------

    public function test_el_recolector_y_el_admin_ven_la_ubicacion_marcada(): void
    {
        $recolector = User::factory()->recolector()->create();
        SolicitudRetiro::factory()->enProceso($recolector)->create(['latitud' => -26.1712345, 'longitud' => -58.2012345]);

        $this->actingAs($recolector)->get(route('recolector.retiros.index'))->assertSee('query=-26.1712345,-58.2012345', false);
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.solicitudes.index'))->assertSee('query=-26.1712345,-58.2012345', false);
    }

    public function test_no_se_muestra_ubicacion_si_el_vecino_no_movio_el_pin(): void
    {
        $sinMarca = SolicitudRetiro::factory()->create();
        // Antes el formulario enviaba siempre el centro de Formosa aunque nadie tocara el mapa.
        $porDefecto = SolicitudRetiro::factory()->create(['latitud' => -26.1849, 'longitud' => -58.1731]);

        $this->assertNull($sinMarca->fresh()->urlMapa());
        $this->assertNull($porDefecto->fresh()->urlMapa());
    }

    public function test_el_formulario_no_envia_una_ubicacion_por_defecto(): void
    {
        $vecino = User::factory()->create();
        $material = Material::factory()->create(['user_id' => $vecino->id]);

        $this->actingAs($vecino)->get(route('solicitudes.create'))->assertDontSee('value="-26.184900"', false);

        $datos = [
            'materiales' => [$material->id], 'direccion' => 'Calle 1', 'telefono_contacto' => '3704-458921',
            'fecha_preferida' => now()->addDay()->toDateString(), 'franja_horaria' => 'tarde',
        ];
        $this->post(route('solicitudes.store'), [...$datos, 'latitud' => '-26.17', 'longitud' => ''])->assertSessionHasErrors('longitud');
        $this->post(route('solicitudes.store'), [...$datos, 'latitud' => '', 'longitud' => ''])->assertSessionHasNoErrors();
        $this->assertNull(SolicitudRetiro::query()->firstOrFail()->latitud);
    }

    // --- Sugerencias ------------------------------------------------------------

    public function test_crear_el_punto_marca_la_sugerencia_como_revisada(): void
    {
        $sugerencia = User::factory()->create()->sugerenciasPunto()->create([
            'nombre' => 'Plaza', 'direccion' => 'Calle 9', 'materiales' => 'Vidrio',
        ]);
        $datos = [
            'nombre' => 'Plaza', 'direccion' => 'Calle 9', 'latitud' => '-26.18', 'longitud' => '-58.17',
            'categorias' => [CategoriaResiduo::query()->value('id')], 'sugerencia_id' => $sugerencia->id,
        ];

        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.puntos-verdes.create', ['sugerencia' => $sugerencia->id]))
            ->assertSee('name="sugerencia_id" value="'.$sugerencia->id.'"', false);

        $this->post(route('admin.puntos-verdes.store'), [...$datos, 'nombre' => ''])->assertSessionHasErrors('nombre');
        $this->assertSame(SugerenciaPunto::PENDIENTE, $sugerencia->fresh()->estado);

        $this->post(route('admin.puntos-verdes.store'), $datos)->assertSessionHasNoErrors();
        $this->assertSame(SugerenciaPunto::REVISADA, $sugerencia->fresh()->estado);
        $this->assertNotNull($sugerencia->fresh()->revisada_at);
    }

    // --- Búsqueda ---------------------------------------------------------------

    public function test_el_admin_busca_solicitudes_por_apellido_o_nombre_completo(): void
    {
        $vecino = User::factory()->create(['name' => 'Rosa', 'apellido' => 'Villalba']);
        SolicitudRetiro::factory()->create(['vecino_id' => $vecino->id, 'direccion' => 'Calle Buscada']);
        SolicitudRetiro::factory()->create(['direccion' => 'Calle Otra']);

        $this->actingAs(User::factory()->admin()->create());

        foreach (['Villalba', 'Rosa Villalba'] as $texto) {
            $this->get(route('admin.solicitudes.index', ['q' => $texto]))
                ->assertSee('Calle Buscada')
                ->assertDontSee('Calle Otra');
        }
    }

    // --- Login ------------------------------------------------------------------

    public function test_despues_del_login_no_se_va_a_una_seccion_de_otro_rol(): void
    {
        $casos = [
            ['/admin/usuarios', 'laura@reciclaje.test', route('vecino.inicio')],
            ['/recolector/retiros', 'admin@reciclaje.test', route('admin.panel')],
            ['/solicitudes/crear', 'coop@reciclaje.test', route('recolector.retiros.index')],
            ['/solicitudes/crear', 'laura@reciclaje.test', url('/solicitudes/crear')],
        ];

        foreach ($casos as [$pedida, $email, $destino]) {
            $this->get($pedida)->assertRedirect(route('login'));
            $this->post('/login', ['email' => $email, 'password' => 'password'])->assertRedirect($destino);
            $this->post('/logout');
        }
    }
}
