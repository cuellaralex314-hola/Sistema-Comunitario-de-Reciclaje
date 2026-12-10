<?php

namespace Database\Seeders;

use App\Models\Barrio;
use Illuminate\Database\Seeder;

class BarrioSeeder extends Seeder
{
    /**
     * Barrios de Formosa capital que se ofrecen en el registro y en las solicitudes.
     * firstOrCreate busca por nombre exacto: si se corrige una tilde acá, el nombre
     * viejo NO se reemplaza, se crea uno nuevo. Revisar la ortografía antes de cargarlos.
     * "Centro", "San Miguel" y "Don Bosco" los usan los usuarios de prueba (UserSeeder).
     */
    public function run(): void
    {
        $barrios = [
            'Centro',
            '2 de Abril',
            '8 de Marzo',
            '16 de Julio',
            '20 de Julio',
            '25 de Mayo',
            'Don Bosco',
            'El Porvenir',
            'Eva Perón',
            'Evita',
            'Guadalupe',
            'Incone',
            'Itatí',
            'Juan Domingo Perón',
            'La Nueva Formosa',
            'La Pilar',
            'Las Orquídeas',
            'Libertad',
            'Lote 111',
            'Luján',
            'República Argentina',
            'San Juan',
            'San Miguel',
            'Simón Bolívar',
            'Venezuela',
            'Villa del Rosario',
        ];

        foreach ($barrios as $nombre) {
            Barrio::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
