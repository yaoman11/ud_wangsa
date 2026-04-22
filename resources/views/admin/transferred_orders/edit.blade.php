@extends('admin_layouts.admin')

@section('content')
<div class="container">
    <h2>Edit Payment Proof</h2>

    <form action="{{ route('admin.transferred_orders.update', $order->invoice_number) }}" 
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Invoice Number</label>
            <input type="text" class="form-control" value="{{ $order->invoice_number }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Customer</label>
            <input type="text" class="form-control" value="{{ $order->customer->name ?? '-' }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Payment Proof</label><br>
            @if($order->payment_proof)
                <img src="{{ asset('storage/' . $order->payment_proof) }}" 
                     alt="Payment Proof" width="200" class="img-thumbnail mb-2">
            @else
                <p class="text-muted">No proof uploaded</p>
            @endif
        </div>

        <div class="mb-3">
            <label for="payment_proof" class="form-label">Upload New Proof</label>
            <input type="file" name="payment_proof" id="payment_proof" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Update Proof</button>
        <a href="{{ route('admin.transferred_orders.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection