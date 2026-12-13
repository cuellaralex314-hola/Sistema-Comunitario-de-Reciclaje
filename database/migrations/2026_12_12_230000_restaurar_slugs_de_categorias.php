<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Repara los slugs de las categorías de la guía que cambiaron al editarlas
 * desde el panel admin (p. ej. «organicos» pasó a «organicos-y-compost»).
 * Los seeders y la guía ilustrada buscan cada categoría por su slug original.
 */
return new class extends Migration
{
    private const SLUGS = [
        'Plásticos (PET / PEAD)' => 'plasticos',
        'Papel y Cartón' => 'papel-carton',
        'Vidrio' => 'vidrio',
        'Metales' => 'metales',
        'Orgánicos y Compost' => 'organicos',
        'Electrónicos y Pilas' => 'electronicos-pilas',
        'Aceite Vegetal Usado' => 'aceite-vegetal',
        'Tetra Brik / Envases Multilaminados' => 'tetra-brik',
        'Telgopor (EPS)' => 'telgopor',
        'Bolsas y Film Plástico' => 'bolsas-film',
        'Textiles y Ropa en Desuso' => 'textiles',
        'Madera y Poda Limpia' => 'madera-poda',
        'Neumáticos Fuera de Uso' => 'neumaticos',
        'Medicamentos Vencidos' => 'medicamentos',
    ];

    public function up(): void
    {
        foreach (self::SLUGS as $nombre => $slug) {
            // Si otra categoría ya usa ese slug no se toca nada: es único.
            if (DB::table('categorias_residuo')->where('slug', $slug)->exists()) {
                continue;
            }

            DB::table('categorias_residuo')->where('nombre', $nombre)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        // Solo corrige datos: no hay nada que deshacer.
    }
};
