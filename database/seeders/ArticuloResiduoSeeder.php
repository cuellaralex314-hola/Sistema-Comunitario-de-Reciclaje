<?php

namespace Database\Seeders;

use App\Models\ArticuloResiduo;
use App\Models\CategoriaResiduo;
use Illuminate\Database\Seeder;

class ArticuloResiduoSeeder extends Seeder
{
    public function run(): void
    {
        $articulosPorCategoria = [
            'plasticos' => [
                'Botella de agua',
                'Botella de gaseosa',
                'Envase de detergente',
                'Envase de shampoo',
            ],
            'papel-carton' => [
                'Caja de cartón',
                'Diario',
                'Revista',
                'Hoja de oficio',
                'Carpeta de cartón',
            ],
            'vidrio' => [
                'Botella de vidrio',
                'Frasco de mermelada',
                'Frasco de conserva',
            ],
            'metales' => [
                'Lata de aluminio',
                'Lata de conserva',
            ],
            'organicos' => [
                'Cáscaras de frutas',
                'Cáscaras de verduras',
                'Yerba usada',
                'Borra de café',
                'Saquito de té',
                'Cáscara de huevo',
            ],
            'electronicos-pilas' => [
                'Cable',
                'Cargador',
                'Celular',
                'Mouse',
                'Teclado',
                'Pequeño electrodoméstico',
                'Pila AA o AAA',
                'Pila botón',
                'Batería pequeña',
            ],
            'aceite-vegetal' => [
                'Aceite de fritura',
                'Aceite de conservas',
            ],
            'tetra-brik' => [
                'Caja de leche',
                'Caja de jugo',
                'Caja de vino',
                'Caja de puré de tomate',
            ],
            'telgopor' => [
                'Bandeja de telgopor',
                'Protector de embalaje',
            ],
            'bolsas-film' => [
                'Bolsa de supermercado',
                'Envoltorio plástico',
                'Film de cocina',
            ],
            'textiles' => [
                'Prenda de vestir',
                'Sábana',
                'Toalla',
                'Retazo de tela',
            ],
            'madera-poda' => [
                'Cajón de madera',
                'Listón de madera',
                'Rama fina',
                'Hojas secas',
            ],
            'neumaticos' => [
                'Cubierta de bicicleta',
                'Cubierta de moto',
                'Cubierta de auto',
            ],
            'medicamentos' => [
                'Blíster de pastillas',
                'Jarabe vencido',
                'Crema medicinal vencida',
            ],
        ];

        foreach ($articulosPorCategoria as $slug => $nombres) {
            $categoria = CategoriaResiduo::query()->where('slug', $slug)->first();

            if ($categoria === null) {
                throw new \RuntimeException("No se puede sembrar artículos: falta la categoría con slug [{$slug}].");
            }

            foreach ($nombres as $nombre) {
                ArticuloResiduo::updateOrCreate(
                    ['nombre' => $nombre],
                    [
                        'categoria_id' => $categoria->id,
                        'instrucciones' => $categoria->instrucciones_preparacion,
                        'reciclable' => $categoria->reciclable,
                    ],
                );
            }
        }
    }
}
