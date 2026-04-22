<!DOCTYPE html>
<html>
<head>
    <title>Stock Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background: #eee; }
        h3 { margin-bottom: 0; }
    </style>
</head>
<body>

    <h3>Stock Activity Report</h3>

    @if(isset($selectedProduct) && $selectedProduct)
        <p><strong>Product:</strong> {{ $selectedProduct->masterProduct->name }} ({{ $selectedProduct->description }})</p>
    @else
        <p><strong>Product:</strong> All Products</p>
    @endif

    @if($startDate && $endDate)
        <p><strong>Period:</strong> {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
    @else
        <p><strong>Period:</strong> All Dates</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Product</th>
                <th>Note</th>
                <th>Qty</th>
                <th>Current Stock</th>
                <th>User</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $index => $log)
                <tr>
                    <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $log->product->masterProduct->name }} ({{ $log->product->description }})</td>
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
                    <td colspan="6" style="text-align: center;">No data available</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($logs->isNotEmpty() && isset($latestStocks) && $latestStocks->count() > 0)
        <h4 style="margin-top: 20px;">Latest Stock Summary</h4>
        <table>
            <thead>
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

</body>
</html>
