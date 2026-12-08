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

    public static function reduceStockByIdWithLock(int $id, int $quantity = 1): bool 
    {
        if ($quantity <= 0) {
            return false;
        }

        $card = self::where('id', $id)
        ->lockForUpdate()
        ->first();

            if (!$card) {
                return false;
            }

            if ($card->stok < $quantity) {
                return false;
            }

            $card->decrement('stok', $quantity);

            return true;

    }

    public static function reduceStockByProductandNamaMember(int $id, string $nama_member, int $quantity = 1): bool
    {
        $nama_member = trim($nama_member);
        if ($quantity <= 0 || $nama_member === '') {
            return false;
        }

        $updated = self::whereKey($id)
            ->where('nama_member', $nama_member)
            ->where('stok', '>=', $quantity)
            ->decrement('stok', $quantity);

        return $updated > 0;
    }
}
