<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public function fillable()
    {
        return [
            'user_id',
            'order_id',
            'midtrans_order_id',
            'harga',
            'payment_method',
            'payment_status',
        ];
    }
}
