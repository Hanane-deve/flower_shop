@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center">🛒 Shopping Cart</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    @if(!empty($cart) && count($cart) > 0)
        <div class="row">
            @foreach($cart as $id => $item)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $item['name'] }}</h5>
                            <p class="card-text">Price: {{ $item['price'] }} MAD</p>
                            <p class="card-text">Quantity: {{ $item['quantity'] }}</p>

                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">
                                    🗑️ Remove
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('checkout') }}" class="btn btn-success btn-lg">
                ✅ Proceed to Checkout
            </a>
        </div>
    @else
        <div class="alert alert-info text-center">
            🚫 Your cart is currently empty
        </div>
    @endif
</div>
@endsection
