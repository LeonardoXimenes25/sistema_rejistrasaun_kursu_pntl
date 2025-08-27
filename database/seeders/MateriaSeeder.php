<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MateriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil satu ID dari masing-masing tabel terkait
        $kategoriaId = DB::table('kategorias')->first()?->id ?? 1;
        $tipuKursuId = DB::table('tipu_kursu')->first()?->id ?? 1;

        DB::table('materias')->insert([
            [
                'kodigu' => 'MAT001',
                'naran' => 'Matematika Dasar',
                'kategoria_id' => $kategoriaId,
                'tipu_kursu_id' => $tipuKursuId,
            ],
            [
                'kodigu' => 'MAT002',
                'naran' => 'Fisika Umum',
                'kategoria_id' => $kategoriaId,
                'tipu_kursu_id' => $tipuKursuId,
            ],
            [
                'kodigu' => 'MAT003',
                'naran' => 'Bahasa Portugis',
                'kategoria_id' => $kategoriaId,
                'tipu_kursu_id' => $tipuKursuId,
            ],
        ]);
    }
}
