<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flower;

class FlowerController extends Controller
{
    // عرض صفحة الزهور
    public function index()
    {
        return view('flowers.index'); 
        // تأكد أن الملف موجود في resources/views/flowers/index.blade.php
    }

    // عرض صفحة المتجر مع جميع الزهور
    public function shop()
    {
        $flowers = Flower::all(); 
        // الأفضل استخدام paginate لو العدد كبير
        // $flowers = Flower::paginate(12);

        return view('shop.index', compact('flowers')); 
        // تأكد أن الملف موجود في resources/views/shop/index.blade.php
    }
}


