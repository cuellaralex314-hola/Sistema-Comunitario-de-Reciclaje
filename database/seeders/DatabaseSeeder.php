<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolSeeder::class,
            PermisoSeeder::class,
            BarrioSeeder::class,
            CategoriaResiduoSeeder::class,
            ArticuloResiduoSeeder::class,
            PuntoRecepcionSeeder::class,
            UserSeeder::class,
        ]);
    }
}
