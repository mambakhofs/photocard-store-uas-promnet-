<?php
 
namespace Database\Seeders;
use Illuminate\Database\Seeder;
 
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutannya penting grup harus ada sebelum card.
        // UserSeeder tidak bergantung pada tabel lain, jadi boleh di awal.
        $this->call([
            UserSeeder::class,
            GrupSeeder::class,
            CardSeeder::class,
        ]);
    }
}
