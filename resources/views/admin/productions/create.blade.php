@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h1 class="mb-4">Add Product Production</h1>

        <form action="{{ route('admin.productions.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="product" class="form-label">Product</label>
                <input type="text" class="form-control" value="{{ $product->masterProduct->name }}" disabled>
                <input type="hidden" name="product_id" value="{{ $product->id }}">
            </div>

            <div class="mb-3">
                <label for="production_date" class="form-label">Production Date</label>
                <input type="date" class="form-control" name="production_date" value="{{ old('production_date', date('Y-m-d')) }}" required>
            </div>

            <div class="mb-3">
                <label for="expired_date" class="form-label">Expired Date</label>
                <input type="date" class="form-control" name="expired_date" value="{{ old('expired_date') }}" required>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" class="form-control" name="quantity" min="1" value="{{ old('quantity') }}" required>
            </div>

            <button type="submit" class="btn btn-success">Submit Production</button>
            <a href="{{ route('admin.productions.product', $product->id) }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection
