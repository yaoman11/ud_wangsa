@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h2 class="mb-4">Stock Activity Report</h2>

        <form method="GET" action="{{ route('admin.stock_reports.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">Product</label>
                <select name="product_id" class="form-select">
                    <option value="">-- All Products --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->masterProduct->name }} ({{ $product->description }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary me-2">Filter</button>

                <a href="{{ route('admin.stock_reports.index') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="card">
            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Note</th>
                            <th>Quantity</th>
                            <th>Current Stock</th>
                            <th>By User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                            <tr>
                                <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    {{ $log->product->masterProduct->name }}
                                    ({{ $log->product->description }})
                                </td>
                                <td>{{ $log->note ?? '-' }}</td>
                                <td>
                                    @if(in_array($log->type, ['production', 'increase', 'adjustment']) && $log->after_stock > $log->before_stock)
                                        +{{ $log->quantity }}
                                    @else
                                        -{{ $log->quantity }}
                                    @endif
                                </td>
                                <td>{{ $log->after_stock }}</td>
                                <td>{{ $log->user->name ?? 'System' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No stock log available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($logs->isNotEmpty())
                    <h5 class="mt-4 mb-3">Latest Stock Summary</h5>
                    <table class="table table-bordered">
                        <thead class="table-secondary">
                            <tr>
                                <th>Product</th>
                                <th>Current Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latestStocks as $product)
                                <tr>
                                    <td>{{ $product->masterProduct->name }} ({{ $product->description }})</td>
                                    <td><strong>{{ $product->stock }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <form action="{{ route('admin.stock_reports.pdf') }}" method="GET" target="_blank" class="mt-3">
                    <input type="hidden" name="product_id" value="{{ request('product_id') }}">
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                    <button class="btn btn-danger">Export PDF</button>
                </form>

                <div class="mt-3">
                    {{ $logs->links() }}
                </div>

            </div>
        </div>
    </div>
@endsection