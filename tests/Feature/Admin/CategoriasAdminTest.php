<?php

namespace Tests\Feature\Admin;

use App\Models\CategoriaResiduo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Gestión de la guía de categorías desde el panel admin.
 */
class CategoriasAdminTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function datos(array $cambios = []): array
    {
        return [
            'nombre' => 'Corcho',
            'descripcion' => 'Tapones de corcho natural.',
            'instrucciones_preparacion' => 'Secos y sin restos.',
            'que_no_va' => 'Tapones sintéticos.',
            'color_hex' => '#A0522D',
            'reciclable' => '1',
            'factor_co2_kg' => '0.75',
            ...$cambios,
        ];
    }

    public function test_un_vecino_no_puede_gestionar_categorias(): void
    {
        $vecino = User::factory()->create();

        $this->actingAs($vecino)->get(route('admin.categorias.index'))->assertForbidden();
        $this->actingAs($vecino)->post(route('admin.categorias.store'), $this->datos())->assertForbidden();
        $this->assertDatabaseMissing('categorias_residuo', ['nombre' => 'Corcho']);
    }

    public function test_el_admin_ve_el_listado_incluidas_las_inactivas(): void
    {
        CategoriaResiduo::factory()->create(['nombre' => 'Categoría oculta', 'activo' => false]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.categorias.index'))
            ->assertOk()
            ->assertSee('Categoría oculta')
            ->assertSee('Inactiva');
    }

    public function test_el_admin_crea_una_categoria_activa_con_slug(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.categorias.store'), $this->datos(['nombre' => 'Corcho Natural']))
            ->assertRedirect(route('admin.categorias.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('categorias_residuo', [
            'nombre' => 'Corcho Natural',
            'slug' => 'corcho-natural',
            'activo' => true,
            'factor_co2_kg' => 0.75,
        ]);

        $this->get(route('categories.index'))->assertSee('Corcho Natural');
    }

    public function test_valida_nombre_unico_y_color(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.categorias.store'), $this->datos(['nombre' => 'Vidrio', 'color_hex' => 'rojo']))
            ->assertSessionHasErrors(['nombre', 'color_hex']);
    }

    public function test_el_admin_edita_una_categoria_sin_cambiar_su_slug(): void
    {
        $categoria = CategoriaResiduo::factory()->create(['nombre' => 'Viejo nombre', 'slug' => 'viejo-nombre']);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.categorias.update', $categoria), $this->datos(['nombre' => 'Nuevo nombre']))
            ->assertRedirect(route('admin.categorias.index'));

        $this->assertSame('Nuevo nombre', $categoria->fresh()->nombre);
        $this->assertSame('viejo-nombre', $categoria->fresh()->slug);
    }

    /** Así falló el despliegue del 12/12/2026: editar la categoría le cambiaba el slug y el seeder la duplicaba. */
    public function test_se_puede_volver_a_sembrar_despues_de_editar_una_categoria(): void
    {
        $categoria = CategoriaResiduo::where('slug', 'organicos')->firstOrFail();
        $total = CategoriaResiduo::count();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.categorias.update', $categoria), $this->datos(['nombre' => $categoria->nombre]))
            ->assertSessionHasNoErrors();

        $this->seed();

        $this->assertSame($total, CategoriaResiduo::count());
        $this->assertSame('organicos', $categoria->fresh()->slug);
    }

    public function test_la_migracion_repara_los_slugs_ya_cambiados(): void
    {
        $organicos = CategoriaResiduo::where('slug', 'organicos')->firstOrFail();
        $organicos->update(['slug' => 'organicos-y-compost']);
        $propia = CategoriaResiduo::factory()->create(['nombre' => 'Corcho', 'slug' => 'corcho']);

        $migracion = require database_path('migrations/2026_12_12_230000_restaurar_slugs_de_categorias.php');
        $migracion->up();

        $this->assertSame('organicos', $organicos->fresh()->slug);
        $this->assertSame('corcho', $propia->fresh()->slug);
        $this->seed();
    }

    public function test_desactivar_oculta_la_categoria_de_la_guia_y_activar_la_vuelve_a_mostrar(): void
    {
        $admin = User::factory()->admin()->create();
        $categoria = CategoriaResiduo::factory()->create(['nombre' => 'Categoría alternable']);

        $this->actingAs($admin)->patch(route('admin.categorias.desactivar', $categoria))->assertRedirect();
        $this->assertFalse($categoria->fresh()->activo);
        // Sin el mensaje flash, que también nombra a la categoría.
        $this->flushSession();
        $this->get(route('categories.index'))->assertDontSee('Categoría alternable');

        $this->actingAs($admin)->patch(route('admin.categorias.activar', $categoria))->assertRedirect();
        $this->assertTrue($categoria->fresh()->activo);
        $this->get(route('categories.index'))->assertSee('Categoría alternable');
    }
}
