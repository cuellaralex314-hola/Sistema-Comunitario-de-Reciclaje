<?php

namespace Tests\Feature\Guide;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriaResiduoGuideTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_busca_plasticos_sin_acentos(): void
    {
        $this->get(route('categories.index', ['search' => 'plasticos']))
            ->assertOk()
            ->assertSee('Plásticos (PET / PEAD)')
            ->assertSee('Botella de agua')
            ->assertSee('Envase de shampoo');
    }

    public function test_busca_carton_sin_acentos(): void
    {
        $this->get(route('categories.index', ['search' => 'carton']))
            ->assertOk()
            ->assertSee('Papel y Cartón')
            ->assertSee('Caja de cartón');
    }

    public function test_busca_electronicos_sin_acentos(): void
    {
        $this->get(route('categories.index', ['search' => 'electronicos']))
            ->assertOk()
            ->assertSee('Electrónicos y Pilas');
    }

    public function test_busca_botellas_en_articulos_de_distintas_categorias(): void
    {
        $this->get(route('categories.index', ['search' => 'botella']))
            ->assertOk()
            ->assertSee('Botella de agua')
            ->assertSee('Botella de gaseosa')
            ->assertSee('Botella de vidrio')
            ->assertDontSee('Frasco de conserva');
    }

    public function test_busca_articulos_sin_distinguir_mayusculas(): void
    {
        $this->get(route('categories.index', ['search' => 'CONSERVA']))
            ->assertOk()
            ->assertSee('Frasco de conserva')
            ->assertSee('Lata de conserva')
            ->assertDontSee('Botella de agua');
    }

    public function test_ignora_espacios_externos_en_la_busqueda(): void
    {
        $this->get(route('categories.index', ['search' => '  plasticos  ']))
            ->assertOk()
            ->assertSee('Plásticos (PET / PEAD)')
            ->assertSee('Botella de agua');
    }

    public function test_muestra_aviso_cuando_no_hay_coincidencias(): void
    {
        $this->get(route('categories.index', ['search' => 'residuo inexistente']))
            ->assertOk()
            ->assertSee('No se encontraron categorías ni artículos para «residuo inexistente».');
    }

    public function test_rechaza_terminos_de_busqueda_mayores_a_cien_caracteres(): void
    {
        $this->get(route('categories.index', ['search' => str_repeat('a', 101)]))
            ->assertSessionHasErrors('search');
    }
}
