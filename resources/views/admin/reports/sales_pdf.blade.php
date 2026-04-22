<!DOCTYPE html>
<html>

<head>
    <title>Sales Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
        }

        th {
            background: #eee;
        }

        h2,
        h4 {
            margin-bottom: 5px;
        }
    </style>
</head>

<body>

    <h2>Sales Report</h2>
    <h4>{{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</h4>

    <p><strong>Total Orders:</strong> {{ $totalOrders }}</p>
    <p><strong>Total Items Sold:</strong> {{ $totalItems }}</p>
    <p><strong>Total Revenue:</strong> Rp{{ number_format($totalRevenue, 2, ',', '.') }}</p>

    <h4>Order List</h4>
    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Total Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                    <td>{{ $order->customer->name ?? '-' }}</td>
                    <td>Rp{{ number_format($order->total_price, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>