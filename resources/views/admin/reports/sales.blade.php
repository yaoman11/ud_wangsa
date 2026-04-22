@extends('admin_layouts.admin')

@section('content')
    <div class="container">

        <h2 class="mb-4">Sales Report</h2>

        <form action="{{ route('admin.reports.sales') }}" method="GET" class="mb-4">

            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Mode</label>
                    <select name="mode" id="mode" class="form-select">
                        <option value="all" {{ $mode == 'all' ? 'selected' : '' }}>All</option>
                        <option value="weekly" {{ $mode == 'weekly' ? 'selected' : '' }}>This Week</option>
                        <option value="monthly" {{ $mode == 'monthly' ? 'selected' : '' }}>This Month</option>
                        <option value="custom" {{ $mode == 'custom' ? 'selected' : '' }}>Custom Range</option>
                    </select>
                </div>

                <div class="col-md-3 custom-range {{ $mode == 'custom' ? '' : 'd-none' }}">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>

                <div class="col-md-3 custom-range {{ $mode == 'custom' ? '' : 'd-none' }}">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
        </form>

        <script>
            document.getElementById('mode').addEventListener('change', function () {
                if (this.value === 'custom') {
                    document.querySelectorAll('.custom-range').forEach(el => el.classList.remove('d-none'));
                } else {
                    document.querySelectorAll('.custom-range').forEach(el => el.classList.add('d-none'));
                }
            });
        </script>

        <div class="card mb-4">
            <div class="card-body">
                <p><strong>Date Range:</strong> 
                    @if($startDate && $endDate)
                        {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                    @else
                        All Time
                    @endif
                </p>
                <p><strong>Total Orders:</strong> {{ $totalOrders }}</p>
                <p><strong>Total Items Sold:</strong> {{ $totalItems }}</p>
                <p><strong>Total Revenue:</strong> Rp{{ number_format($totalRevenue, 2, ',', '.') }}</p>
            </div>
        </div>

        <h4>Order List</h4>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order->invoice_number) }}">{{ $order->invoice_number }}</a></td>
                        <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>Rp{{ number_format($order->total_price, 2, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->invoice_number) }}"
                                class="btn btn-sm btn-info">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No orders found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <a href="{{ route('admin.reports.sales.pdf', request()->query()) }}" class="btn btn-danger mb-3">
            Export PDF
        </a>
    </div>
@endsection