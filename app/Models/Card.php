<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory; // agar model dapat memakai CardFactory

    protected $table = 'card';

    protected $fillable = [
        'grup_id',
        'code',
        'nama_member',
        'nama_grup',
        'album_era',
        'harga',
        'gambar',
        'stok',
    ];

    // Setiap card dimiliki oleh satu grup
    public function grup()
    {
        return $this->belongsTo(Grup::class);
    }
}