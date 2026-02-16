<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // ✅ عرض جميع الطلبات مع فلترة حسب الحالة
    public function index(Request $request)
    {
        $status = $request->get('status'); // الحالة من الرابط

        if ($status) {
            $orders = Order::where('status', $status)->latest()->paginate(10);
        } else {
            $orders = Order::latest()->paginate(10);
        }

        // حساب الإحصائيات
        $pendingCount   = Order::where('status', 'Pending')->count();
        $shippedCount   = Order::where('status', 'Shipped')->count();
        $deliveredCount = Order::where('status', 'Delivered')->count();

        return view('admin.orders.index', compact(
            'orders',
            'status',
            'pendingCount',
            'shippedCount',
            'deliveredCount'
        ));
    }

    // ✅ تحديث حالة الطلب
    public function update(Request $request, Order $order)
    {
        $order->update([
            'status' => $request->status
        ]);

        return redirect()->route('admin.orders.index')->with('success', '✅ تم تحديث حالة الطلب');
    }

    // ✅ عرض تفاصيل طلب واحد
    public function show(Order $order)
    {
        $order->load('items.product', 'customer');

        return view('admin.orders.show', compact('order'));
    }

    // ✅ حذف الطلب
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', '🗑️ تم حذف الطلب بنجاح');
    }

    // ✅ طباعة الفاتورة
    public function invoice(Order $order)
    {
        $order->load('items.product', 'customer');

        return view('admin.orders.invoice', compact('order'));
    }
}
