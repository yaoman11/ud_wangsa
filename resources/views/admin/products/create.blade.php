@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h1>Create Product</h1>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="master_product_name" class="form-label">Product Name</label>
                <input type="text" class="form-control" id="master_product_name" name="master_product_name" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price (Rp)</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock" required>
            </div>

            <div class="mb-3">
                <label for="image_path" class="form-label">Product Image</label>
                <input type="file" class="form-control" id="image_path" name="image_path" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Create Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Products</a>
        </form>
    </div>
@endsection