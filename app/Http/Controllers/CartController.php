<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name"     => $product->name,
                "price"    => $product->price,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', '✅ Product added to cart');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', '🗑️ Product removed from cart');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', '❌ Cart is empty');
        }

        // حفظ بيانات الزبون
        $customer = Customer::updateOrCreate(
            ['email' => $request->email],
            [
                'name'    => $request->name,
                'phone'   => $request->phone,
                'address' => $request->address
            ]
        );

        // إنشاء الطلب
        $order = Order::create([
            'customer_id' => $customer->id,
            'total'       => collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']),
            'status'      => 'Pending',
        ]);

        // إضافة تفاصيل المنتجات
        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $id,
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        session()->forget('cart');
        return redirect()->route('shop.index')->with('success', '✅ Order placed successfully');
    }
}
