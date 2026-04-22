@extends('admin_layouts.admin')

@php
    use Carbon\Carbon;
@endphp

@section('content')
    <div class="container">
        <h2 class="mb-4">Orders of {{ $customer->name }}</h2>

        <p><strong>Phone:</strong> {{ $customer->phone }}</p>
        <p><strong>Address:</strong> {{ $customer->address }}</p>

        @if ($customer->orders->isEmpty())
            <div class="alert alert-info mt-3">This customer has no orders yet.</div>
        @else
            <table class="table table-bordered mt-4">
                <thead class="table-light">
                    <tr>
                        <th>Invoice</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Total Price</th>
                        <th>Payment</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customer->orders as $order)
                        <tr>
                            <td>{{ $order->invoice_number }}</td>
                            <td>{{ Carbon::parse($order->order_date)->format('d M Y') }}</td>
                            <td><span class="badge bg-secondary text-capitalize">{{ $order->status }}</span></td>
                            <td>Rp{{ number_format($order->total_price, 2, ',', '.') }}</td>
                            <td>{{ ucfirst($order->payment_method) }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->invoice_number) }}"
                                    class="btn btn-sm btn-info">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary mt-4">Back to Customers</a>
    </div>
@endsection