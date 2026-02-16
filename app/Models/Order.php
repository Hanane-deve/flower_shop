<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['customer_id', 'total', 'status'];

    // علاقة: الطلب ينتمي لزبون
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // علاقة: الطلب يحتوي عدة منتجات
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
