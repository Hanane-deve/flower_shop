@extends('layouts.admin')

@section('content')
<div class="container my-5">
    <h2>🧾 فاتورة الطلب رقم #{{ $order->id }}</h2>
    <p><strong>الزبون:</strong> {{ $order->customer->name }}</p>
    <p><strong>الهاتف:</strong> {{ $order->customer->phone }}</p>
    <p><strong>العنوان:</strong> {{ $order->customer->address }}</p>
    <p><strong>الحالة:</strong> {{ $order->status }}</p>
    <hr>

    <h4>تفاصيل المنتجات:</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>المجموع</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->price }} درهم</td>
                    <td>{{ $item->price * $item->quantity }} درهم</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>المجموع الكلي:</strong> {{ $order->total }} درهم</p>

    <div class="mt-3">
        <button onclick="window.print()" class="btn btn-success">🖨️ طباعة الفاتورة</button>
    </div>
</div>
@endsection
