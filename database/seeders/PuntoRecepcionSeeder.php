<?php

namespace Database\Seeders;

use App\Models\Barrio;
use App\Models\CategoriaResiduo;
use App\Models\PuntoRecepcion;
use Illuminate\Database\Seeder;

/**
 * Puntos de recepción iniciales del mapa (18).
 *
 * Son lugares reales de Formosa capital usados como DATOS DE DEMOSTRACIÓN:
 * no son puntos verdes oficiales del municipio. Los 13 últimos venían escritos
 * a mano en la vista vieja del mapa y se pasaron acá para que estén en la base.
 *
 * - "categorias": slugs de CategoriaResiduoSeeder (qué materiales recibe).
 * - "barrio": nombre exacto de BarrioSeeder, o null.
 * - "horario": con el formato que entiende HorarioPunto ("Lunes a Viernes: 08:00 - 17:00 hs"),
 *   si no, el mapa muestra "Ver horario" en lugar de Abierto/Cerrado.
 *
 * updateOrCreate busca por nombre: volver a correr el seeder actualiza los datos,
 * no duplica puntos. Los puntos que el admin cargó desde el panel no se tocan.
 */
class PuntoRecepcionSeeder extends Seeder
{
    public function run(): void
    {
        $puntos = [
            // --- Los 5 originales del seeder ---
            [
                'nombre' => 'Punto Verde Central (Plaza San Martín)',
                'direccion' => 'Av. 25 de Mayo y Mitre',
                'latitud' => -26.1852348,
                'longitud' => -58.1743959,
                'horario' => 'Lunes a Sábados: 08:00 - 18:00 hs',
                'barrio' => 'Centro',
                'categorias' => ['plasticos', 'papel-carton'],
            ],
            [
                'nombre' => 'Instituto Pedagógico Provincial (IPP)',
                'direccion' => 'Av. Vilagi',
                'latitud' => -26.1444330,
                'longitud' => -58.1551832,
                'horario' => 'Lunes a Viernes: 08:00 - 19:00 hs',
                'barrio' => null,
                'categorias' => ['electronicos-pilas'],
            ],
            [
                'nombre' => 'Punto Verde Barrio San Martín',
                'direccion' => 'Barrio San Martín, Formosa',
                'latitud' => -26.1833705,
                'longitud' => -58.1686474,
                'horario' => 'Martes a Domingos: 10:00 - 19:00 hs',
                'barrio' => null,
                'categorias' => ['plasticos', 'papel-carton', 'vidrio', 'metales'],
            ],
            [
                'nombre' => 'Punto Verde Paseo Costanera',
                'direccion' => 'Plaza de la Costanera, Formosa',
                'latitud' => -26.1808177,
                'longitud' => -58.1636922,
                'horario' => 'Lunes a Domingos: 09:00 - 21:00 hs',
                'barrio' => null,
                'categorias' => ['vidrio', 'metales'],
            ],
            [
                'nombre' => 'Punto Verde Barrio Eva Perón',
                'direccion' => 'Barrio Eva Perón, Formosa',
                'latitud' => -26.1438314,
                'longitud' => -58.1522081,
                'horario' => 'Miércoles a Domingos: 08:00 - 16:00 hs',
                'barrio' => 'Eva Perón',
                'categorias' => ['organicos'],
            ],

            // --- Los 13 que estaban escritos a mano en la vista vieja del mapa ---
            [
                'nombre' => 'Fuente de Aguas Danzantes (Costanera Vuelta Fermoza)',
                'direccion' => 'Av. Costanera Vuelta Fermoza, Formosa',
                'latitud' => -26.1732331,
                'longitud' => -58.1453882,
                'horario' => 'Lunes a Domingos: 08:00 - 21:00 hs',
                'barrio' => null,
                'categorias' => ['plasticos'],
            ],
            [
                'nombre' => 'Paseo Alma Verde',
                'direccion' => 'Av. Costanera Vuelta Fermoza, Formosa',
                'latitud' => -26.1833707,
                'longitud' => -58.1625455,
                'horario' => 'Martes a Domingos: 09:00 - 20:00 hs',
                'barrio' => null,
                'categorias' => ['vidrio', 'metales'],
            ],
            [
                'nombre' => 'Parque Público "Paraíso de los Niños"',
                'direccion' => 'Av. Néstor Kirchner y Los Pindó, Formosa',
                'latitud' => -26.1858080,
                'longitud' => -58.2018955,
                'horario' => 'Lunes a Domingos: 08:00 - 19:00 hs',
                'barrio' => null,
                'categorias' => ['plasticos', 'papel-carton'],
            ],
            [
                'nombre' => 'Reserva de Biosfera Laguna Oca',
                'direccion' => 'Camino a Laguna Oca, Formosa',
                'latitud' => -26.1938344,
                'longitud' => -58.1705583,
                'horario' => 'Miércoles a Domingos: 08:00 - 18:00 hs',
                'barrio' => null,
                'categorias' => ['organicos', 'madera-poda'],
            ],
            [
                'nombre' => 'Catedral Nuestra Señora del Carmen',
                'direccion' => 'Av. 25 de Mayo 314, Formosa',
                'latitud' => -26.1835177,
                'longitud' => -58.1675252,
                'horario' => 'Lunes a Sábados: 08:30 - 18:00 hs',
                'barrio' => 'Centro',
                'categorias' => ['papel-carton'],
            ],
            [
                'nombre' => 'Museo Histórico y Regional "Juan Pablo Duffard"',
                'direccion' => 'Av. 25 de Mayo y Belgrano, Formosa',
                'latitud' => -26.1824599,
                'longitud' => -58.1647514,
                'horario' => 'Martes a Sábados: 08:30 - 17:30 hs',
                'barrio' => 'Centro',
                'categorias' => ['papel-carton'],
            ],
            [
                'nombre' => 'Casa de la Artesanía',
                'direccion' => 'San Martín 802, Formosa',
                'latitud' => -26.1821122,
                'longitud' => -58.1637446,
                'horario' => 'Lunes a Sábados: 08:00 - 19:00 hs',
                'barrio' => 'Centro',
                'categorias' => ['textiles', 'papel-carton'],
            ],
            [
                'nombre' => 'Peatonal Rivadavia',
                'direccion' => 'Calle Rivadavia, Centro, Formosa',
                'latitud' => -26.1809673,
                'longitud' => -58.1669889,
                'horario' => 'Lunes a Sábados: 08:30 - 19:30 hs',
                'barrio' => 'Centro',
                'categorias' => ['plasticos', 'metales'],
            ],
            [
                'nombre' => 'Casa Libertad',
                'direccion' => 'Mitre 556, Formosa',
                'latitud' => -26.1814318,
                'longitud' => -58.1717905,
                'horario' => 'Lunes a Viernes: 08:00 - 17:00 hs',
                'barrio' => 'Centro',
                'categorias' => ['papel-carton', 'plasticos'],
            ],
            [
                'nombre' => 'Plaza República Argentina',
                'direccion' => 'Plaza República Argentina, Formosa',
                'latitud' => -26.1378567,
                'longitud' => -58.1647724,
                'horario' => 'Lunes a Domingos: 08:00 - 19:00 hs',
                'barrio' => 'República Argentina',
                'categorias' => ['plasticos', 'papel-carton', 'vidrio', 'metales'],
            ],
            [
                'nombre' => 'Parroquia Sagrada Familia',
                'direccion' => 'Av. Soldado Formoseño en Malvinas y Ester Elías de Cánepa, Formosa',
                'latitud' => -26.1410404,
                'longitud' => -58.1593319,
                'horario' => 'Martes a Domingos: 09:00 - 18:00 hs',
                'barrio' => null,
                'categorias' => ['vidrio', 'plasticos'],
            ],
            [
                'nombre' => 'Hospital Distrito Sanitario N.º 8 Eva Perón',
                'direccion' => 'Ana Esther de Cánepa 1225, B° Eva Perón, Formosa',
                'latitud' => -26.1411211,
                'longitud' => -58.1578164,
                'horario' => 'Lunes a Viernes: 08:00 - 16:00 hs',
                'barrio' => 'Eva Perón',
                'categorias' => ['medicamentos', 'electronicos-pilas'],
            ],
            [
                'nombre' => 'Parque Acuático "17 de Octubre"',
                'direccion' => 'Av. Pte. Raúl Ricardo Alfonsín, Zona Norte, Formosa',
                'latitud' => -26.1425709,
                'longitud' => -58.1571039,
                'horario' => 'Miércoles a Domingos: 09:00 - 19:00 hs',
                'barrio' => null,
                'categorias' => ['plasticos', 'metales'],
            ],
        ];

        foreach ($puntos as $datos) {
            $punto = PuntoRecepcion::updateOrCreate(
                ['nombre' => $datos['nombre']],
                [
                    'direccion' => $datos['direccion'],
                    'latitud' => $datos['latitud'],
                    'longitud' => $datos['longitud'],
                    'horario' => $datos['horario'],
                    'telefono' => null,
                    'barrio_id' => $datos['barrio'] ? Barrio::query()->where('nombre', $datos['barrio'])->value('id') : null,
                    'activo' => true,
                ],
            );

            $categoriaIds = [];

            foreach ($datos['categorias'] as $slug) {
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
