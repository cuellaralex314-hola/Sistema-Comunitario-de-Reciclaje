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
                'descripcion' => 'Cáscaras de frutas y verduras, yerba usada, café, saquitos de té y cáscaras de huevo.',
                'instrucciones_preparacion' => 'Sin plásticos, carnes, lácteos ni aceites en exceso.',
                'color_hex' => '#84CC16',
                'reciclable' => false,
            ],
            [
                'slug' => 'electronicos-pilas',
                'nombre' => 'Electrónicos y Pilas',
                'descripcion' => 'Cables, cargadores, celulares viejos, teclados, pequeños electrodomésticos, pilas y baterías pequeñas.',
                'instrucciones_preparacion' => 'Aparatos completos, secos y sin desarmar. Pilas y baterías en un envase cerrado, sin pérdida de líquidos.',
                'color_hex' => '#8B5CF6',
                'reciclable' => false,
            ],
            [
                'slug' => 'aceite-vegetal',
                'nombre' => 'Aceite Vegetal Usado',
                'descripcion' => 'Aceite de cocina ya utilizado en frituras o conservas.',
                'instrucciones_preparacion' => 'Frío, colado y dentro de botella plástica bien cerrada con tapa.',
                'color_hex' => '#F59E0B',
                'reciclable' => true,
            ],
            [
                'slug' => 'tetra-brik',
                'nombre' => 'Tetra Brik / Envases Multilaminados',
                'descripcion' => 'Cajas de leche, jugo, vino o puré de tomate.',
                'instrucciones_preparacion' => 'Enjuagados por dentro, escurridos y aplastados.',
                'color_hex' => '#10B981',
                'reciclable' => true,
            ],
            [
                'slug' => 'telgopor',
                'nombre' => 'Telgopor (EPS)',
                'descripcion' => 'Bandejas y protectores de embalaje de electrodomésticos o productos.',
                'instrucciones_preparacion' => 'Limpio, seco y sin restos de comida ni cinta adhesiva.',
                'color_hex' => '#6366F1',
                'reciclable' => true,
            ],
            [
                'slug' => 'bolsas-film',
                'nombre' => 'Bolsas y Film Plástico',
                'descripcion' => 'Bolsas de supermercado, envoltorios plásticos limpios y film de cocina.',
                'instrucciones_preparacion' => 'Limpios y secos; agrupados dentro de una misma bolsa.',
                'color_hex' => '#0EA5E9',
                'reciclable' => true,
            ],
            [
                'slug' => 'textiles',
                'nombre' => 'Textiles y Ropa en Desuso',
                'descripcion' => 'Prendas, sábanas, toallas y retazos de tela.',
                'instrucciones_preparacion' => 'Limpios y secos (y en buen estado si es para donación o reutilización).',
                'color_hex' => '#A855F7',
                'reciclable' => true,
            ],
            [
                'slug' => 'madera-poda',
                'nombre' => 'Madera y Poda Limpia',
                'descripcion' => 'Cajones de madera, listones pequeños, ramas finas y hojas secas.',
                'instrucciones_preparacion' => 'Secos, sin clavos salientes ni restos de pintura tóxica.',
                'color_hex' => '#B45309',
                'reciclable' => true,
            ],
            [
                'slug' => 'neumaticos',
                'nombre' => 'Neumáticos Fuera de Uso',
                'descripcion' => 'Cubiertas de bicicleta, moto o auto en desuso.',
                'instrucciones_preparacion' => 'Limpios y sin acumulación de agua en su interior.',
                'color_hex' => '#374151',
                'reciclable' => true,
            ],
            [
                'slug' => 'medicamentos',
                'nombre' => 'Medicamentos Vencidos',
                'descripcion' => 'Blísteres, jarabes, cremas y medicamentos en desuso o vencidos.',
                'instrucciones_preparacion' => 'En su envase original, sin tirar por el desagüe ni mezclar con residuos comunes.',
                'color_hex' => '#EF4444',
                'reciclable' => false,
            ],
        ];

        // kg de CO₂ evitados por kg reciclado. Valores de referencia aproximados
        // (promedios de factores de reciclaje publicados); el admin los puede
        // ajustar desde «Categorías». Sin factor = no suma al impacto.
        $factoresCo2 = [
            'plasticos' => 1.50,
            'papel-carton' => 0.90,
            'vidrio' => 0.30,
            'metales' => 4.00,
            'organicos' => 0.20,
            'electronicos-pilas' => 1.50,
            'aceite-vegetal' => 2.80,
            'tetra-brik' => 0.60,
            'telgopor' => 1.50,
            'bolsas-film' => 1.40,
            'textiles' => 3.00,
            'madera-poda' => 0.40,
            'neumaticos' => 0.50,
            'medicamentos' => null,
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
                    'factor_co2_kg' => $factoresCo2[$categoria['slug']] ?? null,
                    'activo' => true,
                ],
            );
        }
    }
}
