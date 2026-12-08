<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
            Supplier::create([
                'nama_supplier' => 'Ktown4U',
                'alamat' => 'Jl.SM ENT, 27. Korean',
                'email' => 'ktwon4u@email.com',
            ]);
            Supplier::create([
                'nama_supplier' => 'Makestar',
                'alamat' => 'Jl.YG ENT, 27. Korean',
                'email' => 'makestar@email.com',
            ]);
            Supplier::create([
                'nama_supplier' => 'Soundwave',
                'alamat' => 'Jl.JYP ENT, 27. Korean',
                'email' => 'soundwave@email.com',
            ]);
            Supplier::create([
                'nama_supplier' => 'Withmuu',
                'alamat' => 'Jl.MOREVS ENT, 27. Korean',
                'email' => 'withmuu@email.com',
            ]);
            Supplier::create([
                'nama_supplier' => 'Everline',
                'alamat' => 'Jl.NEWJS ENT, 27. Korean',
                'email' => 'everline@email.com',
            ]);
        }
}