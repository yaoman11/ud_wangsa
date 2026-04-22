@extends('admin_layouts.admin')
@section('content')
    <div class="container">
        <h1 class="mb-4">Add New Customer</h1>
        <form action="{{ route('admin.customers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Customer</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Back to Customer List</a>
        </form>
    </div>
@endsection