<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: grup harus ada sebelum card
        $this->call([
            GrupSeeder::class,
            CardSeeder::class,
            UserSeeder::class,
            SupplierSeeder::class,
        ]);
    }
}