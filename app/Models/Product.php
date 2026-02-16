<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'description'];

    // ✅ علاقة: المنتج ممكن يظهر في عدة طلبات
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
