@extends('layouts.frontend')

@section('title', 'Product List')

@section('content')
    <h1 class="mb-4">Our Products</h1>
    <div class="row">
        @forelse ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top" alt="{{ $product->name }}">
                    @else
                        <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="No Image">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ $product->description }}</p>
                        <p class="text-primary fw-bold">Rp {{ number_format($product->price, 2, ',', '.') }}</p>
                        <p class="text-muted">Stock: {{ $product->stock }}</p>
                        <form action="{{ route('frontend.cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-success w-100 mt-2">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>No products found.</p>
        @endforelse
    </div>
@endsection