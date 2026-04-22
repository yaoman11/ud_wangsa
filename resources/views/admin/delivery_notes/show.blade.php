@extends('admin_layouts.admin')

@php
    use Carbon\Carbon;
@endphp

@section('content')
    <div class="container">
        <h2 class="mb-4">Delivery Note</h2>

        <h5>Order Details</h5>

        @foreach($note->orders as $order)
            <div class="card mb-4">
                <div class="card-header">
                    <strong>Order - {{ $order->invoice_number }}</strong>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Order Information</h6>
                            <ul>
                                <li><strong>Invoice:</strong> {{ $order->invoice_number }}</li>
                                <li><strong>Order Date:</strong> {{ Carbon::parse($order->order_date)->format('d M Y') }}</li>
                                <li><strong>Delivery Date:</strong>
                                    {{ $order->delivery_date ? Carbon::parse($order->delivery_date)->format('d M Y') : '-' }}
                                </li>
                                <li><strong>Status:</strong> <span
                                        class="badge bg-secondary text-capitalize">{{ $order->status }}</span></li>
                                <li><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</li>
                                <li><strong>Total Price:</strong> Rp{{ number_format($order->total_price, 2, ',', '.') }}</li>
                            </ul>
                        </div>

                        <div class="col-md-6">
                            <h6>Customer Information</h6>
                            <ul>
                                <li><strong>Name:</strong> {{ $order->customer->name }}</li>
                                <li><strong>Phone:</strong> {{ $order->customer->phone }}</li>
                                <li><strong>Address:</strong> {{ $order->customer->address }}</li>
                            </ul>
                        </div>
                    </div>

                    <h6>Ordered Products</h6>
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Description</th>
                                <th>Qty</th>
                                <th>Price (each)</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderItems as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->product->masterProduct->name ?? '-' }}</td>
                                    <td>{{ $item->product->description ?? '-' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp{{ number_format($item->price, 2, ',', '.') }}</td>
                                    <td>Rp{{ number_format($item->quantity * $item->price, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        <div class="mt-4">
            <a href="{{ route('admin.delivery_notes.index') }}" class="btn btn-secondary">Back to Delivery Notes</a>
        </div>
    </div>
@endsection