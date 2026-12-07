<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $daftarSupplier = ['Ktown4u', 'Makestar', 'Soundwave', 'Withmuu', 'Everline'];

        foreach ($daftarSupplier as $nama) {
            Supplier::create(['nama_supplier' => $nama]);
        }
    }
}