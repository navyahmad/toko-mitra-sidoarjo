<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = ['id'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi produk
    public function product()
    {
        return $this->belongsTo(Product::class)->withDefault();
    }
}
