@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h2 class="mb-4">Transferred Orders</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Invoice Number</th>
                    <th>Customer</th>
                    <th>Payment Proof</th>
                    <th>Order Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order->invoice_number) }}">{{ $order->invoice_number }}</a>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>
                            @if($order->payment_proof)
                                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Payment Proof" width="120"
                                    class="img-thumbnail">
                            @else
                                <span class="text-muted">No proof uploaded</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.transferred_orders.edit', $order->invoice_number) }}"
                                class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.transferred_orders.delete', $order->invoice_number) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this order?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No transferred orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection