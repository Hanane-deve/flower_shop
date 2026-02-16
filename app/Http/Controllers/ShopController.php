<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ShopController extends Controller
{
    // عرض كل المنتجات
    public function index()
    {
        $products = Product::all(); // يجلب كل المنتجات من قاعدة البيانات
        return view('shop.index', compact('products'));
    }

    // عرض تفاصيل منتج واحد
    public function show(Product $product)
    {
        return view('shop.show', compact('product'));
    }
}
