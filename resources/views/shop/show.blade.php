@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2>{{ $product->name }}</h2>

    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" width="300" class="mb-3">
    @endif

    <p><strong>Price:</strong> {{ $product->price }} MAD</p>
    <p><strong>Description:</strong> {{ $product->description }}</p>

    <a href="{{ route('shop.index') }}" class="btn btn-secondary">⬅️ Back to Shop</a>
</div>
@endsection
