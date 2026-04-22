@extends('admin_layouts.admin')

@section('content')
    <style>
        .card-title {
            font-size: 1.1rem;
            font-weight: bold;
        }

        .card-text {
            font-size: 0.95rem;
        }
    </style>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Product List</h1>
            <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-success ms-auto">+ Add New Product</a>
        </div>

        <form method="GET" action="{{ route('admin.products.index') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by product name..."
                    value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </div>
        </form>

        <div class="row">
            @forelse ($products as $product)
                @php
                    $colors = ['#f8d7da', '#d4edda', '#d1ecf1', '#fff3cd', '#e2e3e5'];
                    $bgColor = $colors[array_rand($colors)];
                @endphp

                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow" style="background-color: {{ $bgColor }};">
                        @if ($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top"
                                alt="{{ $product->masterProduct->name ?? 'No name' }}" style="height: 200px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No image"
                                style="height: 200px; object-fit: cover;">
                        @endif

                        <div class="card-body d-flex flex-column justify-content-between">
                            <h5 class="card-title mb-2">{{ $product->masterProduct->name ?? 'Unknown Product' }}</h5>
                            <p class="card-text mb-2">{{ $product->description }}</p>
                            <p class="card-text mb-1"><strong>Price:</strong>
                                Rp.{{ number_format($product->price, 2, ',', '.') }}</p>
                            <p class="card-text mb-3"><strong>Stock:</strong> {{ $product->stock }}</p>

                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                class="btn btn-outline-dark btn-sm mt-auto w-100">Edit</a>

                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mt-2 w-100">Delete</button>
                            </form>

                            <a href="{{ route('admin.productions.product', $product->id) }}"
                                class="btn btn-outline-dark btn-sm mt-2 w-100">View Production History</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">No products found.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
