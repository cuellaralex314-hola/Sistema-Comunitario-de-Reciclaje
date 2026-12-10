<?php

namespace Tests\Feature\Guide;

use App\Models\CategoriaResiduo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClasificacionResiduosTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_usuario_sin_autenticar_puede_consultar_la_clasificacion(): void
    {
        $categoria = CategoriaResiduo::create([
            'nombre' => 'Categoría REC-68 activa',
            'slug' => 'categoria-rec-68-activa',
            'descripcion' => 'Descripción explícita de clasificación.',
            'instrucciones_preparacion' => 'Preparación explícita de prueba.',
            'color_hex' => '#3B82F6',
            'reciclable' => true,
            'activo' => true,
        ]);

        $categoria->articulos()->create([
            'nombre' => 'Artículo REC-68 asociado',
            'instrucciones' => 'Instrucción explícita del artículo.',
            'reciclable' => true,
        ]);

        $this->get('/categorias')
            ->assertOk()
            ->assertSee('Categoría REC-68 activa')
            ->assertSee('Descripción explícita de clasificación.')
            ->assertSee('Preparación explícita de prueba.')
            ->assertSee('Artículo REC-68 asociado');
    }

    public function test_no_muestra_categorias_inactivas_ni_sus_articulos(): void
    {
        CategoriaResiduo::create([
            'nombre' => 'Categoría REC-68 visible',
            'slug' => 'categoria-rec-68-visible',
            'descripcion' => 'Categoría activa de prueba.',
            'instrucciones_preparacion' => 'Preparación activa.',
            'color_hex' => '#22C55E',
            'reciclable' => true,
            'activo' => true,
        ]);

        $inactiva = CategoriaResiduo::create([
            'nombre' => 'Categoría REC-68 inactiva',
            'slug' => 'categoria-rec-68-inactiva',
            'descripcion' => 'Esta categoría no debe mostrarse.',
            'instrucciones_preparacion' => 'Estas instrucciones no deben mostrarse.',
            'color_hex' => '#6B7280',
            'reciclable' => true,
            'activo' => false,
        ]);

        $inactiva->articulos()->create([
            'nombre' => 'Artículo REC-68 inactivo',
            'instrucciones' => 'Este artículo no debe mostrarse.',
            'reciclable' => true,
        ]);

        $this->get('/categorias')
            ->assertOk()
            ->assertSee('Categoría REC-68 visible')
            ->assertDontSee('Categoría REC-68 inactiva')
            ->assertDontSee('Esta categoría no debe mostrarse.')
            ->assertDontSee('Estas instrucciones no deben mostrarse.')
            ->assertDontSee('Artículo REC-68 inactivo');
    }
}
