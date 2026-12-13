<?php

namespace Tests\Feature;

use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\PuntoRecepcion;
use App\Models\SolicitudRetiro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class InicioVecinoTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function usuario(string $nombre = 'laura'): User
    {
        return User::where('email', "$nombre@reciclaje.test")->firstOrFail();
    }

    public function test_un_vecino_nuevo_no_ve_datos_de_ejemplo(): void
    {
        $this->actingAs($this->usuario())->get('/vecino')
            ->assertOk()
            ->assertViewHas('resumen', ['activas' => 0, 'completadas' => 0, 'puntos_verdes' => PuntoRecepcion::where('activo', true)->count(), 'publicaciones' => 0])
            ->assertSee('Todavía no pediste ningún retiro.')
            ->assertSee('Todavía no hay materiales publicados.')
            ->assertDontSee('SOL-0')
            ->assertDontSee('Carlos Gómez');
    }

    public function test_publicar_y_pedir_un_retiro_se_refleja_en_el_inicio(): void
    {
        $this->actingAs($this->usuario());

        $this->get('/vecino')
            ->assertSee(route('solicitudes.create'))
            ->assertSee(route('publications.create'));
        $this->get(route('solicitudes.create'))->assertOk();
        $this->get(route('publications.create'))->assertOk();

        $this->post(route('publications.store'), [
            'category_id' => CategoriaResiduo::value('id'),
            'descripcion' => 'Botellas limpias',
            'quantity' => 3,
            'unit' => 'bolsas',
            'direccion' => 'Calle Privada 123',
        ])->assertSessionHasNoErrors();

        $this->get('/vecino')
            ->assertViewHas('resumen', fn ($r) => $r['publicaciones'] === 1)
            ->assertSee('Botellas limpias')
            ->assertDontSee('Calle Privada 123');

        $this->post(route('solicitudes.store'), [
            'materiales' => [Material::value('id')],
            'direccion' => 'Calle Privada 123',
            'telefono_contacto' => '3704-000000',
            'fecha_preferida' => now()->addDay()->toDateString(),
            'franja_horaria' => 'mañana',
        ])->assertSessionHasNoErrors();

        $solicitud = SolicitudRetiro::sole();

        $this->get('/vecino')
            ->assertViewHas('resumen', fn ($r) => $r['activas'] === 1 && $r['publicaciones'] === 0)
            ->assertSee('SOL-'.str_pad($solicitud->id, 4, '0', STR_PAD_LEFT));
    }

    public function test_no_se_ven_las_solicitudes_de_otro_vecino(): void
    {
        SolicitudRetiro::factory()->create(['vecino_id' => $this->usuario('diego')->id]);

        $this->actingAs($this->usuario())->get('/vecino')
            ->assertViewHas('resumen', fn ($r) => $r['activas'] === 0)
            ->assertDontSee('SOL-');
    }

    public function test_muestra_todos_los_estados_de_solicitud(): void
    {
        $estados = ['completada' => 'Completada', 'cancelada' => 'Cancelada', 'rechazada' => 'Rechazada', 'en_proceso' => 'Asignada'];

        foreach ($estados as $estado => $texto) {
            SolicitudRetiro::query()->delete();
            SolicitudRetiro::factory()->create(['vecino_id' => $this->usuario()->id, 'estado' => $estado]);

            $this->actingAs($this->usuario())->get('/vecino')->assertOk()->assertSee($texto);
        }
    }

    public function test_la_portada_muestra_los_puntos_de_la_base(): void
    {
        PuntoRecepcion::query()->delete();
        PuntoRecepcion::factory()->create(['nombre' => 'Punto real', 'activo' => true]);

        $this->get('/')->assertOk()->assertSee('Punto real')->assertDontSee('Punto Verde Central');
    }

    public function test_la_portada_muestra_solo_5_puntos_pero_cuenta_todos(): void
    {
        PuntoRecepcion::query()->delete();
        PuntoRecepcion::factory()->count(7)->create(['activo' => true]);

        $this->get('/')
            ->assertOk()
            ->assertViewHas('puntos', fn ($puntos) => $puntos->count() === 5)
            ->assertViewHas('totalPuntos', 7)
            ->assertSee(route('puntos-verdes.index'));
    }

    /** @return array<string, array{string, string, string}> */
    public static function secciones(): array
    {
        return [
            'portada' => ['laura', '/', 'Inicio'],
            'inicio' => ['laura', '/vecino', 'Inicio'],
            'guía' => ['laura', '/categorias', 'Guía de Categorías'],
            'puntos' => ['laura', '/puntos-verdes', 'Puntos de Recepción'],
            'publicaciones' => ['laura', '/publicaciones', 'Publicaciones'],
            'nueva publicación' => ['laura', '/publicaciones/crear', 'Publicaciones'],
            'del barrio' => ['laura', '/barrio/publicaciones', 'Del barrio'],
            'nueva solicitud' => ['laura', '/solicitudes/crear', 'Solicitudes'],
            'solicitudes admin' => ['admin', '/admin/solicitudes', 'Solicitudes'],
            'panel' => ['admin', '/admin/usuarios', 'Panel admin'],
        ];
    }

    #[DataProvider('secciones')]
    public function test_el_menu_marca_solo_la_seccion_actual(string $usuario, string $url, string $seccion): void
    {
        $html = $this->actingAs($this->usuario($usuario))->get($url)->assertOk()->getContent();
        preg_match_all('/aria-current="page"[^>]*>\s*([^<]+?)\s*</', $html, $m);

        $this->assertSame([$seccion, $seccion], $m[1]); // escritorio y móvil
    }

    public function test_el_404_conserva_la_sesion_y_no_marca_ninguna_seccion(): void
    {
        $this->actingAs($this->usuario());

        $this->get('/no-existe')
            ->assertNotFound()
            ->assertSee('Cerrar sesión')
            ->assertDontSee('aria-current="page"', false);
    }
}
