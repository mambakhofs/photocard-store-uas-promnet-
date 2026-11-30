<?php

namespace Database\Seeders;

use App\Models\Grup;
use Illuminate\Database\Seeder;

class GrupSeeder extends Seeder
{
    public function run(): void
    {
        $daftarGrup = ['NCT', 'LNGSHOT', 'ANIME', 'DONGHUA', 'THAI'];

        foreach ($daftarGrup as $nama) {
            Grup::create(['nama_grup' => $nama]);
        }
    }
}