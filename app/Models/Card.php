<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    use HasFactory;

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
        'supplier',
        'supplier_id'
    ];

    public function grup()
    {
        return $this->belongsTo(Grup::class);
    }

    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('assetsUser/img/cards/1.jpg');
        }

        return str_starts_with($this->gambar, 'course/')
            ? asset('assetsUser/img/' . $this->gambar)
            : asset('storage/' . $this->gambar);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
