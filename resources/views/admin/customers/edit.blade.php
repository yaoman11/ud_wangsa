@extends('admin_layouts.admin')
@section('content')
    <div class="container">
        <h1>Edit Customer</h1>
        <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $customer->name }}" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ $customer->phone }}" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3" required>{{ $customer->address }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Customer</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Back to Customers</a>
        </form>
    </div>
@endsection