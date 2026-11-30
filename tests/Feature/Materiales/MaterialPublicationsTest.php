<?php

namespace Tests\Feature\Materiales;

use App\Models\CategoriaResiduo;
use App\Models\Material;
use App\Models\Permiso;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialPublicationsTest extends TestCase
{
    use RefreshDatabase;

    private Rol $rolVecino;

    private CategoriaResiduo $categoria;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rolVecino = Rol::firstOrCreate(
            ['nombre' => 'vecino'],
            ['descripcion' => 'Vecino de prueba'],
        );
        $permiso = Permiso::firstOrCreate(
            ['clave' => 'materiales.publicar'],
            ['descripcion' => 'Publicar materiales reciclables'],
        );
        $this->rolVecino->permisos()->syncWithoutDetaching([$permiso->id]);

        $this->categoria = CategoriaResiduo::create([
            'nombre' => 'Plásticos REC-30',
            'slug' => 'plasticos-rec-30',
            'descripcion' => 'Categoría usada en pruebas REC-30.',
            'instrucciones_preparacion' => 'Limpios y secos.',
            'color_hex' => '#3B82F6',
            'reciclable' => true,
            'activo' => true,
        ]);
    }

    public function test_un_visitante_no_puede_acceder_a_las_publicaciones(): void
    {
        $this->get(route('publications.index'))->assertRedirect(route('login'));
        $this->get(route('publications.create'))->assertRedirect(route('login'));
    }

    public function test_un_vecino_consulta_sus_publicaciones(): void
    {
        $vecino = $this->vecino();
        $this->material($vecino, ['descripcion' => 'Publicación propia']);

        $this->actingAs($vecino)
            ->get(route('publications.index'))
            ->assertOk()
            ->assertSee('Publicación propia');
    }

    public function test_no_muestra_publicaciones_de_otro_vecino(): void
    {
        $vecino = $this->vecino();
        $otro = $this->vecino();
        $this->material($vecino, ['descripcion' => 'Material visible propio']);
        $this->material($otro, ['descripcion' => 'Material privado ajeno']);

        $this->actingAs($vecino)
            ->get(route('publications.index'))
            ->assertOk()
            ->assertSee('Material visible propio')
            ->assertDontSee('Material privado ajeno');
    }

    public function test_registra_una_publicacion_valida(): void
    {
        $vecino = $this->vecino();

        $this->actingAs($vecino)
            ->post(route('publications.store'), $this->datosMaterial())
            ->assertRedirect(route('publications.index'));

        $this->assertDatabaseHas('materiales', [
            'user_id' => $vecino->id,
            'categoria_id' => $this->categoria->id,
            'cantidad' => 2.5,
            'unidad' => 'kg',
            'direccion_referencia' => 'Av. San Martín 123',
            'estado' => Material::DISPONIBLE,
        ]);
    }

    public function test_rechaza_cantidad_igual_a_cero(): void
    {
        $this->actingAs($this->vecino())
            ->post(route('publications.store'), $this->datosMaterial(['quantity' => 0]))
            ->assertSessionHasErrors('quantity');
    }

    public function test_rechaza_cantidad_negativa(): void
    {
        $this->actingAs($this->vecino())
            ->post(route('publications.store'), $this->datosMaterial(['quantity' => -1]))
            ->assertSessionHasErrors('quantity');
    }

    public function test_rechaza_unidad_que_no_pertenece_al_catalogo(): void
    {
        $this->actingAs($this->vecino())
            ->post(route('publications.store'), $this->datosMaterial(['unit' => 'cajas']))
            ->assertSessionHasErrors('unit');
    }

    public function test_rechaza_direccion_vacia_y_recorta_espacios(): void
    {
        $vecino = $this->vecino();

        $this->actingAs($vecino)
            ->post(route('publications.store'), $this->datosMaterial(['direccion' => '   ']))
            ->assertSessionHasErrors('direccion');

        $this->actingAs($vecino)
            ->post(route('publications.store'), $this->datosMaterial(['direccion' => '  Calle Uno 45  ']))
            ->assertRedirect(route('publications.index'));

        $this->assertDatabaseHas('materiales', [
            'user_id' => $vecino->id,
            'direccion_referencia' => 'Calle Uno 45',
        ]);
    }

    public function test_rechaza_una_categoria_que_no_existe(): void
    {
        $this->actingAs($this->vecino())
            ->post(route('publications.store'), $this->datosMaterial(['category_id' => 999999]))
            ->assertSessionHasErrors('category_id');
    }

    public function test_el_propietario_puede_editar_su_publicacion(): void
    {
        $vecino = $this->vecino();
        $material = $this->material($vecino);

        $this->actingAs($vecino)
            ->put(route('publications.update', $material), $this->datosMaterial([
                'descripcion' => 'Descripción actualizada',
                'quantity' => 4,
            ]))
            ->assertRedirect(route('publications.index'));

        $this->assertDatabaseHas('materiales', [
            'id' => $material->id,
            'user_id' => $vecino->id,
            'descripcion' => 'Descripción actualizada',
            'cantidad' => 4,
        ]);
    }

    public function test_otro_vecino_no_puede_editar_la_publicacion(): void
    {
        $propietario = $this->vecino();
        $otro = $this->vecino();
        $material = $this->material($propietario);

        $this->actingAs($otro)
            ->put(route('publications.update', $material), $this->datosMaterial())
            ->assertForbidden();

        $this->assertDatabaseHas('materiales', [
            'id' => $material->id,
            'user_id' => $propietario->id,
            'estado' => Material::DISPONIBLE,
        ]);
    }

    public function test_el_propietario_puede_retirar_su_publicacion(): void
    {
        $vecino = $this->vecino();
        $material = $this->material($vecino);

        $this->actingAs($vecino)
            ->delete(route('publications.destroy', $material))
            ->assertRedirect(route('publications.index'));

        $this->assertDatabaseHas('materiales', [
            'id' => $material->id,
            'user_id' => $vecino->id,
            'estado' => Material::RETIRADO,
        ]);
    }

    public function test_otro_vecino_no_puede_retirar_la_publicacion(): void
    {
        $propietario = $this->vecino();
        $otro = $this->vecino();
        $material = $this->material($propietario);

        $this->actingAs($otro)
            ->delete(route('publications.destroy', $material))
            ->assertForbidden();

        $this->assertDatabaseHas('materiales', [
            'id' => $material->id,
            'user_id' => $propietario->id,
            'estado' => Material::DISPONIBLE,
        ]);
    }

    public function test_user_id_del_formulario_no_cambia_el_propietario(): void
    {
        $vecino = $this->vecino();
        $otro = $this->vecino();

        $this->actingAs($vecino)
            ->post(route('publications.store'), $this->datosMaterial(['user_id' => $otro->id]))
            ->assertRedirect(route('publications.index'));

        $this->assertDatabaseHas('materiales', [
            'user_id' => $vecino->id,
            'categoria_id' => $this->categoria->id,
            'descripcion' => 'Botellas reciclables limpias',
        ]);
        $this->assertDatabaseMissing('materiales', [
            'user_id' => $otro->id,
            'descripcion' => 'Botellas reciclables limpias',
        ]);
    }

    private function vecino(): User
    {
        return User::factory()->create(['rol_id' => $this->rolVecino->id]);
    }

    private function material(User $vecino, array $overrides = []): Material
    {
        $datos = $this->datosMaterial();
        $datos['categoria_id'] = $datos['category_id'];
        $datos['cantidad'] = $datos['quantity'];
        $datos['unidad'] = $datos['unit'];
        $datos['direccion_referencia'] = $datos['direccion'];
        unset($datos['category_id'], $datos['quantity'], $datos['unit'], $datos['direccion']);

        return $vecino->materiales()->create(array_merge($datos, $overrides));
    }

    private function datosMaterial(array $overrides = []): array
    {
        return array_merge([
            'category_id' => $this->categoria->id,
            'descripcion' => 'Botellas reciclables limpias',
            'quantity' => 2.5,
            'unit' => 'kg',
            'direccion' => 'Av. San Martín 123',
        ], $overrides);
    }
}
