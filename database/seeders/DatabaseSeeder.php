<?php

namespace Database\Seeders;

use App\Models\FatinKursu;
use App\Models\Kategoria;
use App\Models\TipuKursu;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            KategoriaSeeder::class,
            DepartamentuSeeder::class,
            DivisaunSeeder::class,
            FundusSeeder::class,
            UnidadeSeeder::class,
            FatinKursuSeeder::class,
            TipuKursuSeeder::class,
            MateriaSeeder::class,
        ]);
    }
}
