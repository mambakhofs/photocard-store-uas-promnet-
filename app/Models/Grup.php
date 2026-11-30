<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grup extends Model
{
    // Nama tabel ditulis manual karena Laravel akan menebak "grups"
    protected $table = 'grup';

    // Kolom yang boleh diisi secara massal (create / update)
    protected $fillable = ['nama_grup'];

    // Satu grup memiliki banyak card
    public function card()
    {
        return $this->hasMany(Card::class);
    }
}