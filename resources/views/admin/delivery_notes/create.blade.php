@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h2 class="mb-4">Create Delivery Note</h2>

        {{-- Tampilkan error validasi --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.delivery_notes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="courier_id" class="form-label">Select Courier</label>
                <select name="courier_id" id="courier_id" class="form-control" required>
                    <option value="">-- Select Courier --</option>
                    @foreach($couriers as $courier)
                        <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Select Orders</label>
                <p class="text-muted">* Pilih order dengan delivery date yang sama untuk dimasukkan ke 1 delivery note.</p>

                @php
                    $groupedOrders = $orders->groupBy('delivery_date');
                @endphp

                @foreach($groupedOrders as $date => $orderGroup)
                    <h5 class="mt-3">Delivery Date: {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderGroup as $order)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="orders[]" value="{{ $order->invoice_number }}">
                                    </td>
                                    <td>{{ $order->invoice_number }}</td>
                                    <td>{{ $order->customer->name ?? '-' }}</td>
                                    <td>{{ $order->customer->address ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            </div>

            <button type="submit" class="btn btn-primary">Create Delivery Note</button>
            <a href="{{ route('admin.delivery_notes.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection