@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Products</a>
            <h2>Production History - {{ $product->masterProduct->name }}</h2>
            <a href="{{ route('admin.productions.create', ['product_id' => $product->id]) }}" class="btn btn-primary">Add
                Production</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Production Date</th>
                    <th>Expired Date</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($product->productProductions as $item)
                    <tr>
                        <td>{{ $item->production->production_date }}</td>
                        <td>{{ $item->expired_date }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>
                            <form action="{{ route('admin.productions.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Delete this production record?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No production data available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection