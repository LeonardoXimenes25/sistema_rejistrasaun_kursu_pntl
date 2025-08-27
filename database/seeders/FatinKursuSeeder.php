<?php

namespace Database\Seeders;

use App\Models\FatinKursu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FatinKursuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Contoh ID dari kategori (pastikan ada di tabel kategorias)
        $kategoriId = DB::table('kategorias')->first()?->id ?? 1;

        DB::table('fatin_kursu')->insert([
            [
                'kodigu' => 'FK001',
                'naran' => 'Lab Komputer',
                'kategoria_id' => $kategoriId,
            ],
            [
                'kodigu' => 'FK002',
                'naran' => 'Ruang Multimedia',
                'kategoria_id' => $kategoriId,
            ],
            [
                'kodigu' => 'FK003',
                'naran' => 'Kelas Teori',
                'kategoria_id' => $kategoriId,
            ],
        ]);
    }
}
