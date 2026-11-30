<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Grup;
use Illuminate\Database\Seeder;

class CardSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Data manual: card yang ditampilkan pada katalog
        $nct = Grup::firstOrCreate(['nama_grup' => 'NCT']);
        $lngshot = Grup::firstOrCreate(['nama_grup' => 'LNGSHOT']);

        Card::create([
            'grup_id' => $nct->id,
            'code' => 'PC-001TY',
            'nama_member' => 'Taeyong',
            'nama_grup' => 'NCT 127',
            'album_era' => 'Fact Check',
            'harga' => 150000,
            'gambar' => 'card/1.png',
            'stok' => 7,
        ]);

        Card::create([
            'grup_id' => $nct->id,
            'code' => 'PC-002JH',
            'nama_member' => 'Jaehyun',
            'nama_grup' => 'NCT 127',
            'album_era' => '2 Baddies',
            'harga' => 180000,
            'gambar' => 'card/2.png',
            'stok' => 4,
        ]);

        Card::create([
            'grup_id' => $lngshot->id,
            'code' => 'PC-003RY',
            'nama_member' => 'Ryul',
            'nama_grup' => 'LNGSHOT',
            'album_era' => 'SWISH',
            'harga' => 289000,
            'gambar' => 'card/3.png',
            'stok' => 0,
        ]);

        // 2) Data dummy: 12 card acak dibuat oleh CardFactory
        Card::factory()->count(12)->create();
    }
}