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
                        'reciclable' => true,
                    ],
                );
            }
        }
    }
}
