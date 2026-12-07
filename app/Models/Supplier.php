<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'nama_supplier',
        'email',
        'alamat',
    ];

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class, 'supplier_id');
    }
}