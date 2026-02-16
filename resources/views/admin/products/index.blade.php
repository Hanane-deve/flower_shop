@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-success">
                    🌸 Product Management
                </h2>

                <a href="{{ route('admin.products.create') }}" class="btn btn-success shadow-sm">
                    + Add Product
                </a>
            </div>

            <table class="table table-hover table-bordered align-middle shadow-sm">
                <thead class="table-success text-center">
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="text-center">
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td class="text-success fw-bold">{{ $product->price }} MAD</td>
                        <td>{{ $product->description }}</td>
                        <td>

                            <a href="{{ route('admin.products.edit', $product->id) }}" 
                               class="btn btn-sm btn-outline-primary me-1">
                                Edit
                            </a>

                            <form action="{{ route('admin.products.destroy', $product->id) }}" 
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
