@extends('admin_layouts.admin')
@section('content')
    <div class="container">
        <h1>Edit Product</h1>
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="master_product_name" class="form-label">Edit Product Name</label>
                <input type="text" class="form-control" id="master_product_name" name="master_product_name"
                    value="{{ $product->masterProduct->name ?? '' }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"
                    required>{{ $product->description }}</textarea>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price (Rp)</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" value="{{ $product->price }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock" value="{{ $product->stock }}" disabled>
            </div>

            <div class="mb-3">
                <label for="image_path" class="form-label">Product Image</label>
                <input type="file" class="form-control" id="image_path" name="image_path" accept="image/*">
                @if($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" width="150">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Products</a>
        </form>
    </div>
@endsection