@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2>🌸 Our Products</h2>

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ $product->price }} MAD</p>
                        <p class="card-text">{{ $product->description }}</p>
                        <a href="{{ route('shop.show', $product->id) }}" class="btn btn-primary">View Product</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination Links --}}
    {{ $products->links() }}
</div>
@endsection
