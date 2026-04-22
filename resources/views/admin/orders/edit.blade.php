@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h2>Edit Order - {{ $order->invoice_number }}</h2>

        <form action="{{ route('admin.orders.update', $order->invoice_number) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Customer</label>
                <input type="text" class="form-control" value="{{ $order->customer->name ?? '-' }}" disabled>
            </div>

            <div class="mb-3">
                <label>Delivery Address</label>
                <textarea name="order_address" class="form-control">{{ $order->order_address }}</textarea>
            </div>

            <div class="mb-3">
                <label>Delivery Phone</label>
                <input type="text" name="order_phone" class="form-control" value="{{ $order->order_phone }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="processed" {{ $order->status == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="delivering" {{ $order->status == 'delivering' ? 'selected' : '' }}>Delivering</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Order</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection