<?php
 
namespace Database\Seeders;
 
use App\Models\User;
use Illuminate\Database\Seeder;
 
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun petugas (admin)
        User::create([
            'name'     => 'Admin Binggo',
            'email'    => 'admin@binggo.test',
            'password' => 'binggo123',   // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'admin',
        ]);
 
        // Akun user (user biasa)
        User::create([
            'name'     => 'Ryul',
            'email'    => 'ryulnyul@email.com',
            'password' => 'ryulnyul123',   // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'user',
        ]);
    }
}
