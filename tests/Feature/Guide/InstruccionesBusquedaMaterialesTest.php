<?php

namespace Tests\Feature\Guide;

use App\Models\CategoriaResiduo;
use App\Models\PuntoRecepcion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstruccionesBusquedaMaterialesTest extends TestCase
{
    use RefreshDatabase;

    public function test_buscar_un_articulo_muestra_su_categoria_instrucciones_y_puntos_activos(): void
    {
        $categoria = CategoriaResiduo::create([
            'nombre' => 'Plásticos de prueba REC-69',
            'slug' => 'plasticos-prueba-rec-69',
            'descripcion' => 'Descripción de clasificación REC-69.',
            'instrucciones_preparacion' => 'Limpios y secos.',
            'color_hex' => '#3B82F6',
            'reciclable' => true,
            'activo' => true,
        ]);

        $categoria->articulos()->create([
            'nombre' => 'Botella REC-69',
            'instrucciones' => 'Enjuagar antes de entregar.',
            'reciclable' => true,
        ]);

        $puntoActivo = PuntoRecepcion::create([
            'nombre' => 'Punto REC-69 activo',
            'direccion' => 'Dirección activa de prueba',
            'latitud' => -26.1852348,
            'longitud' => -58.1743959,
            'horario' => 'Horario activo de prueba',
            'activo' => true,
        ]);
        $categoria->puntosRecepcion()->attach($puntoActivo);

        $puntoInactivo = PuntoRecepcion::create([
            'nombre' => 'Punto REC-69 inactivo',
            'direccion' => 'Dirección inactiva de prueba',
            'latitud' => -26.1833705,
            'longitud' => -58.1686474,
            'horario' => 'Horario inactivo de prueba',
            'activo' => false,
        ]);
        $categoria->puntosRecepcion()->attach($puntoInactivo);

        $this->get(route('categories.index', ['search' => 'botella']))
            ->assertOk()
            ->assertSee('Plásticos de prueba REC-69')
            ->assertSee('Descripción de clasificación REC-69.')
            ->assertSee('Limpios y secos.')
            ->assertSee('Botella REC-69')
            ->assertSee('Puntos de recepción')
            ->assertSee('Punto REC-69 activo')
            ->assertSee('Dirección activa de prueba')
            ->assertSee('Horario activo de prueba')
            ->assertDontSee('Punto REC-69 inactivo')
            ->assertDontSee('Dirección inactiva de prueba');
    }
}
