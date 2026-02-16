@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2>📦 Orders Management</h2>

    <div class="mb-3">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">All</a>
        <a href="{{ route('admin.orders.index', ['status' => 'Pending']) }}" class="btn btn-warning">Pending ({{ $pendingCount }})</a>
        <a href="{{ route('admin.orders.index', ['status' => 'Shipped']) }}" class="btn btn-info">Shipped ({{ $shippedCount }})</a>
        <a href="{{ route('admin.orders.index', ['status' => 'Delivered']) }}" class="btn btn-success">Delivered ({{ $deliveredCount }})</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->customer?->name ?? 'No Customer' }}</td>
                    <td>{{ $order->customer?->phone ?? 'N/A' }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->total }} MAD</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-primary btn-sm">View</a>
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Shipped" {{ $order->status == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                            </select>
                        </form>
                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Are you sure you want to delete this order?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $orders->links() }}
</div>
@endsection
