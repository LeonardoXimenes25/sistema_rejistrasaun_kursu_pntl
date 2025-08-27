<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipuKursuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil satu ID dari tabel kategorias (pastikan tabel ini sudah ada datanya)
        $kategoriId = DB::table('kategorias')->first()?->id ?? 1;

        DB::table('tipu_kursu')->insert([
            [
                'kodigu' => 'TK001',
                'naran' => 'Kursu Informátika',
                'kategoria_id' => $kategoriId,
            ],
            [
                'kodigu' => 'TK002',
                'naran' => 'Kursu Língua Inglesa',
                'kategoria_id' => $kategoriId,
            ],
            [
                'kodigu' => 'TK003',
                'naran' => 'Kursu Lideransa',
                'kategoria_id' => $kategoriId,
            ],
        ]);
    }
}
