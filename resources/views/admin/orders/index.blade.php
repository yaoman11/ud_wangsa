@extends('admin_layouts.admin')

@php
    use Carbon\Carbon;
@endphp

@section('content')
    <div class="container">
        <h2 class="mb-4">Order List</h2>

        <div class="mb-3 d-flex gap-2 flex-wrap align-items-center">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm" 
                       placeholder="Search Invoice..." value="{{ request('search') }}" style="width: 200px;">
                <button type="submit" class="btn btn-sm btn-outline-primary">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                @endif
            </form>
        </div>

        <div class="mb-3 d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.orders.index') }}"
                class="btn btn-sm {{ request('status') == null ? 'btn-primary' : 'btn-outline-primary' }}">
                All Orders
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'processed']) }}"
                class="btn btn-sm {{ request('status') == 'processed' ? 'btn-primary' : 'btn-outline-primary' }}">
                Processed
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'delivering']) }}"
                class="btn btn-sm {{ request('status') == 'delivering' ? 'btn-primary' : 'btn-outline-primary' }}">
                Delivering
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}"
                class="btn btn-sm {{ request('status') == 'completed' ? 'btn-primary' : 'btn-outline-primary' }}">
                Completed
            </a>
            <a href="{{ route('admin.orders.create') }}" class="btn btn-sm btn-success ms-auto">+ Add New Order</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Invoice Number</th>
                    <th>
                        <div class="d-flex align-items-center gap-2">
                            <span>Order Date</span>
                            <select class="form-select form-select-sm" style="width: auto; font-size: 0.875rem;" 
                                    onchange="window.location.href='{{ route('admin.orders.index') }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)), sort_date: this.value}).toString()">
                                <option value="">Sort</option>
                                <option value="asc" {{ request('sort_date') == 'asc' ? 'selected' : '' }}>Oldest</option>
                                <option value="desc" {{ request('sort_date') == 'desc' ? 'selected' : '' }}>Newest</option>
                            </select>
                        </div>
                    </th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>
                        <div class="d-flex align-items-center gap-2">
                            <span>Payment</span>
                            <select class="form-select form-select-sm" style="width: auto; font-size: 0.875rem;" 
                                    onchange="window.location.href='{{ route('admin.orders.index') }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)), sort_payment: this.value}).toString()">
                                <option value="">All</option>
                                <option value="cod" {{ request('sort_payment') == 'cod' ? 'selected' : '' }}>COD</option>
                                <option value="transfer" {{ request('sort_payment') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                        </div>
                    </th>
                    <th>Address</th>
                    <th>
                        <div class="d-flex align-items-center gap-2">
                            <span>Customer</span>
                            <select class="form-select form-select-sm" style="width: auto; font-size: 0.875rem;" 
                                    onchange="window.location.href='{{ route('admin.orders.index') }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)), sort: this.value}).toString()">
                                <option value="">Sort</option>
                                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
                                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
                            </select>
                        </div>
                    </th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order->invoice_number) }}">{{ $order->invoice_number }}</a>
                        </td>
                        <td>{{ Carbon::parse($order->order_date)->format('d M Y') }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>Rp{{ number_format($order->total_price, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($order->payment_method) }}</td>
                        <td>{{ $order->order_address ?? '-' }}</td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->order_phone ?? '-' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.orders.edit', $order->invoice_number) }}"
                                    class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.orders.destroy', $order->invoice_number) }}" method="POST"
                                    onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection