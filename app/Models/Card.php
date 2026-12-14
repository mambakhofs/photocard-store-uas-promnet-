<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    use HasFactory; //membuat data palsu dri factory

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

    public function grup(): BelongsTo //data grup dimiliki oleh model grup
    {
        return $this->belongsTo(Grup::class, 'grup_id');
    }

    public function getGambarUrlAttribute(): string //untuk menyimpan gambar di storage
    {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : asset('assetsUser/img/cards/1.jpg');
    }

    public function supplier(): BelongsTo //data supplier dimiliki oleh model supplier
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public static function reduceStockByIdWithLock(int $id, int $quantity = 1): bool  //untuk mengurangi stok berdasarkan id dan stok di lock sblm user selesai payment 
    {
        if ($quantity <= 0) {
            return false;
        }

        $card = self::where('id', $id)
        ->lockForUpdate()
        ->first();

            if (!$card) {
                return false; //memeriksa card
            }

            if ($card->stok < $quantity) {
                return false;
            }

            $card->decrement('stok', $quantity); //mengurangi stok 

            return true;

    }

    public static function reduceStockByProductandNamaMember(int $id, string $nama_member, int $quantity = 1): bool //untuk mengurangi stok berdasarkan id dan nama member
    {
        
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
