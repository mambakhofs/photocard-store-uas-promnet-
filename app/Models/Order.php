<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'midtrans_order_id',
        'kode_order',
        'name',
        'email',
        'phone',
        'alamat',
        'user_id',
        'nama_member',
        'quantity',
        'harga',
        'image_url',
        'card_code',
        'payment_status',
        'delivery_status',
    ];
}