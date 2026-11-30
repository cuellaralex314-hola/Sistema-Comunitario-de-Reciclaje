<?php

namespace Database\Seeders;

use App\Models\CategoriaResiduo;
use Illuminate\Database\Seeder;

class CategoriaResiduoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'slug' => 'plasticos',
                'nombre' => 'Plásticos (PET / PEAD)',
                'descripcion' => 'Botellas de agua, gaseosas, envases de detergente y shampoo.',
                'instrucciones_preparacion' => 'Limpios, secos y aplastados.',
                'color_hex' => '#EAB308',
                'reciclable' => true,
            ],
            [
                'slug' => 'papel-carton',
                'nombre' => 'Papel y Cartón',
                'descripcion' => 'Cajas, diarios, revistas, hojas de oficio y carpetas de cartón.',
                'instrucciones_preparacion' => 'Sin restos de comida ni mojados.',
                'color_hex' => '#3B82F6',
                'reciclable' => true,
            ],
            [
                'slug' => 'vidrio',
                'nombre' => 'Vidrio',
                'descripcion' => 'Botellas de vidrio, frascos de mermelada y conservas.',
                'instrucciones_preparacion' => 'Enjuagados y sin tapas metálicas.',
                'color_hex' => '#22C55E',
                'reciclable' => true,
            ],
            [
                'slug' => 'metales',
                'nombre' => 'Metales',
                'descripcion' => 'Latas de aluminio (gaseosa/cerveza) y latas de conserva.',
                'instrucciones_preparacion' => 'Enjuagadas y compactadas.',
                'color_hex' => '#6B7280',
                'reciclable' => true,
            ],
            [
                'slug' => 'organicos',
                'nombre' => 'Orgánicos y Compost',
                'descripcion' => null,
                'instrucciones_preparacion' => null,
                'color_hex' => '#84CC16',
                'reciclable' => false,
            ],
            [
                'slug' => 'electronicos-pilas',
                'nombre' => 'Electrónicos y Pilas',
                'descripcion' => null,
                'instrucciones_preparacion' => null,
                'color_hex' => '#8B5CF6',
                'reciclable' => false,
            ],
        ];

        foreach ($categorias as $categoria) {
            CategoriaResiduo::updateOrCreate(
                ['slug' => $categoria['slug']],
                [
                    'nombre' => $categoria['nombre'],
                    'descripcion' => $categoria['descripcion'],
                    'instrucciones_preparacion' => $categoria['instrucciones_preparacion'],
                    'que_no_va' => null,
                    'color_hex' => $categoria['color_hex'],
                    'reciclable' => $categoria['reciclable'],
                    'factor_co2_kg' => null,
                    'activo' => true,
                ],
            );
        }
    }
}
