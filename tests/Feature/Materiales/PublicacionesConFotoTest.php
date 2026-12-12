<?php

namespace Tests\Feature\Materiales;

use App\Models\Barrio;
use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Publicaciones con foto y nota, y la página "Publicaciones del barrio".
 */
class PublicacionesConFotoTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** PNG real de 1x1 píxel (pasa la regla "image" sin necesitar GD). */
    private function foto(string $nombre = 'foto.png'): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($nombre, $png);
    }

    /** Archivo subido real: Laravel detecta el tipo por el contenido, no por la extensión. */
    private function archivoReal(string $nombre, string $contenido): UploadedFile
    {
        $ruta = tempnam(sys_get_temp_dir(), 'subida');
        file_put_contents($ruta, $contenido);

        return new UploadedFile($ruta, $nombre, null, null, true);
    }

    private function vecino(array $datos = []): User
    {
        return User::factory()->create(['rol_id' => Rol::VECINO] + $datos);
    }

    private function datos(array $extra = []): array
    {
        return [
            'category_id' => CategoriaResiduo::where('slug', 'plasticos')->value('id'),
            'descripcion' => 'Botellas PET limpias',
            'quantity' => 3,
            'unit' => 'bolsas',
            'direccion' => 'Calle Falsa 123',
        ] + $extra;
    }

    public function test_publica_con_foto_y_nota(): void
    {
        $vecino = $this->vecino();

        $this->actingAs($vecino)
            ->post(route('publications.store'), $this->datos(['foto' => $this->foto(), 'nota' => '  Las dejo en la vereda.  ']))
            ->assertRedirect(route('publications.index'));

        $material = $vecino->materiales()->sole();
        $this->assertSame('Las dejo en la vereda.', $material->nota);
        $this->assertNotNull($material->foto_path);
        Storage::disk('public')->assertExists($material->foto_path);
    }

    public function test_la_foto_y_la_nota_son_opcionales(): void
    {
        $vecino = $this->vecino();

        $this->actingAs($vecino)
            ->post(route('publications.store'), $this->datos(['nota' => '   ']))
            ->assertSessionHasNoErrors();

        $material = $vecino->materiales()->sole();
        $this->assertNull($material->foto_path);
        $this->assertNull($material->nota);
    }

    public function test_rechaza_un_archivo_que_no_es_imagen_y_una_nota_larga(): void
    {
        $this->actingAs($this->vecino())
            ->post(route('publications.store'), $this->datos([
                'foto' => $this->archivoReal('virus.jpg', '<?php echo 1;'),
                'nota' => str_repeat('a', 141),
            ]))
            ->assertSessionHasErrors(['foto', 'nota']);

        $this->assertSame(0, Material::count());
    }

    public function test_al_editar_una_foto_nueva_reemplaza_y_borra_la_anterior(): void
    {
        $vecino = $this->vecino();
        $this->actingAs($vecino)->post(route('publications.store'), $this->datos(['foto' => $this->foto('vieja.png')]));
        $material = $vecino->materiales()->sole();
        $vieja = $material->foto_path;

        $this->actingAs($vecino)
            ->put(route('publications.update', $material), $this->datos(['foto' => $this->foto('nueva.png')]))
            ->assertRedirect(route('publications.index'));

        $material->refresh();
        $this->assertNotSame($vieja, $material->foto_path);
        Storage::disk('public')->assertMissing($vieja);
        Storage::disk('public')->assertExists($material->foto_path);
    }

    public function test_al_editar_sin_foto_nueva_la_foto_se_conserva_y_se_puede_quitar(): void
    {
        $vecino = $this->vecino();
        $this->actingAs($vecino)->post(route('publications.store'), $this->datos(['foto' => $this->foto()]));
        $material = $vecino->materiales()->sole();
        $ruta = $material->foto_path;

        $this->actingAs($vecino)->put(route('publications.update', $material), $this->datos());
        $this->assertSame($ruta, $material->refresh()->foto_path);

        $this->actingAs($vecino)->put(route('publications.update', $material), $this->datos(['quitar_foto' => '1']));
        $this->assertNull($material->refresh()->foto_path);
        Storage::disk('public')->assertMissing($ruta);
    }

    public function test_la_pagina_del_barrio_muestra_solo_disponibles_y_sin_direccion(): void
    {
        $autora = $this->vecino(['name' => 'María', 'apellido' => 'González', 'barrio_id' => Barrio::where('nombre', 'Centro')->value('id')]);
        Material::factory()->for($autora, 'vecino')->create([
            'descripcion' => 'Frascos disponibles', 'nota' => 'Sin tapas', 'direccion_referencia' => 'Mitre 742',
        ]);
        Material::factory()->for($autora, 'vecino')->reservado()->create(['descripcion' => 'Frascos reservados']);

        $this->actingAs($this->vecino())
            ->get(route('publicaciones.barrio'))
            ->assertOk()
            ->assertSee('Frascos disponibles')
            ->assertSee('Sin tapas')
            ->assertSee('María G.')
            ->assertSee('B° Centro')
            ->assertDontSee('Frascos reservados')
            ->assertDontSee('Mitre 742')
            ->assertDontSee('González');
    }

    public function test_la_pagina_del_barrio_filtra_por_categoria(): void
    {
        $vidrio = CategoriaResiduo::where('slug', 'vidrio')->firstOrFail();
        $metales = CategoriaResiduo::where('slug', 'metales')->firstOrFail();
        Material::factory()->create(['categoria_id' => $vidrio->id, 'descripcion' => 'Frascos de vidrio']);
        Material::factory()->create(['categoria_id' => $metales->id, 'descripcion' => 'Latas de aluminio']);

        $this->actingAs($this->vecino())
            ->get(route('publicaciones.barrio', ['categoria' => 'vidrio']))
            ->assertOk()
            ->assertSee('Frascos de vidrio')
            ->assertDontSee('Latas de aluminio');
    }

    public function test_un_visitante_no_ve_la_pagina_del_barrio(): void
    {
        $this->get(route('publicaciones.barrio'))->assertRedirect(route('login'));
    }

    public function test_el_inicio_del_vecino_muestra_la_seccion_con_la_foto(): void
    {
        $autora = $this->vecino();
        $this->actingAs($autora)->post(route('publications.store'), $this->datos(['foto' => $this->foto(), 'nota' => 'Están enjuagadas']));
        $material = Material::sole();

        $this->actingAs($this->vecino())
            ->get(route('vecino.inicio'))
            ->assertOk()
            ->assertSee('Publicaciones del barrio')
            ->assertSee('Están enjuagadas')
            ->assertSee($material->foto_url)
            ->assertSee(route('publicaciones.barrio'));
    }
}
