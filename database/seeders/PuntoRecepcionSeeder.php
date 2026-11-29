<?php

namespace Database\Seeders;

use App\Models\CategoriaResiduo;
use App\Models\PuntoRecepcion;
use Illuminate\Database\Seeder;

class PuntoRecepcionSeeder extends Seeder
{
    public function run(): void
    {
        $puntos = [
            [
                'nombre' => 'Punto Verde Central (Plaza San Martín)',
                'direccion' => 'Av. 25 de Mayo y Mitre',
                'latitud' => -26.1852348,
                'longitud' => -58.1743959,
                'horario' => 'Lunes a Sábados: 08:00 - 18:00 hs',
                'categorias' => ['plasticos', 'papel-carton'],
            ],
            [
                'nombre' => 'Instituto Pedagógico Provincial (IPP)',
                'direccion' => 'Av. Vilagi',
                'latitud' => -26.1444330,
                'longitud' => -58.1551832,
                'horario' => 'Lunes a Viernes: 08:00 - 19:00 hs',
                'categorias' => ['electronicos-pilas'],
            ],
            [
                'nombre' => 'Punto Verde Barrio San Martín',
                'direccion' => 'Barrio San Martín, Formosa',
                'latitud' => -26.1833705,
                'longitud' => -58.1686474,
                'horario' => 'Martes a Domingos: 10:00 - 19:00 hs',
                'categorias' => ['plasticos', 'papel-carton', 'vidrio', 'metales'],
            ],
            [
                'nombre' => 'Punto Verde Paseo Costanera',
                'direccion' => 'Plaza de la Costanera, Formosa',
                'latitud' => -26.1808177,
                'longitud' => -58.1636922,
                'horario' => 'Lunes a Domingos: 09:00 - 21:00 hs',
                'categorias' => ['vidrio', 'metales'],
            ],
            [
                'nombre' => 'Punto Verde Barrio Eva Perón',
                'direccion' => 'Barrio Eva Perón, Formosa',
                'latitud' => -26.1438314,
                'longitud' => -58.1522081,
                'horario' => 'Miércoles a Domingos: 08:00 - 16:00 hs',
                'categorias' => ['organicos'],
            ],
        ];

        foreach ($puntos as $datos) {
            $slugs = $datos['categorias'];
            unset($datos['categorias']);

            $punto = PuntoRecepcion::updateOrCreate(
                ['nombre' => $datos['nombre']],
                [
                    'direccion' => $datos['direccion'],
                    'latitud' => $datos['latitud'],
                    'longitud' => $datos['longitud'],
                    'horario' => $datos['horario'],
                    'telefono' => null,
                    'barrio_id' => null,
                    'activo' => true,
                ],
            );

            $categoriaIds = [];

            foreach ($slugs as $slug) {
                $categoria = CategoriaResiduo::query()->where('slug', $slug)->first();

                if ($categoria === null) {
                    throw new \RuntimeException("No se puede asociar el punto [{$punto->nombre}]: falta la categoría con slug [{$slug}].");
                }

                $categoriaIds[] = $categoria->id;
            }

            $punto->categorias()->sync($categoriaIds);
        }
    }
}
