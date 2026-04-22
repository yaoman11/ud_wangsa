<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Orders;
use App\Models\OrderItems;
use App\Models\ProductProduction;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function salesReport(Request $request)
    {
        $mode = $request->get('mode', 'all');

        if ($mode === 'weekly') {
            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();
        } elseif ($mode === 'monthly') {
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
        } elseif ($mode === 'all') {
            $startDate = null;
            $endDate = null;
        } else {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
        }

        if ($mode === 'all') {
            $orders = Orders::all();
        } else {
            $orders = Orders::whereBetween('order_date', [$startDate, $endDate])->get();
        }

        $totalRevenue = $orders->sum('total_price');
        $totalOrders = $orders->count();

        $totalItems = 0;
        foreach ($orders as $o) {
            foreach ($o->orderItems as $item) {
                $totalItems += $item->quantity;
            }
        }

        return view('admin.reports.sales', compact(
            'orders',
            'mode',
            'totalRevenue',
            'totalOrders',
            'totalItems',
            'startDate',
            'endDate'
        ));
    }

    public function exportSalesPDF(Request $request)
    {
        $mode = $request->get('mode', 'all');

        if ($mode === 'weekly') {
            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();
        } elseif ($mode === 'monthly') {
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
        } elseif ($mode === 'all') {
            $startDate = null;
            $endDate = null;
        } else {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
        }

        if ($mode === 'all') {
            $orders = Orders::all();
        } else {
            $orders = Orders::whereBetween('order_date', [$startDate, $endDate])->get();
        }

        $totalRevenue = $orders->sum('total_price');
        $totalOrders = $orders->count();

        $totalItems = 0;
        foreach ($orders as $o) {
            foreach ($o->orderItems as $item) {
                $totalItems += $item->quantity;
            }
        }

        $pdf = Pdf::loadView('admin.reports.sales_pdf', [
            'orders' => $orders,
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'totalItems' => $totalItems,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'mode' => $mode
        ]);

        return $pdf->download('sales_report_' . now()->format('YmdHis') . '.pdf');
    }

    public function exportStockPDF(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : now()->startOfMonth();
        $endDate   = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfMonth();

        $stockIn = ProductProduction::with(['product.masterProduct'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $stockOut = OrderItems::with(['product.masterProduct'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalIn = $stockIn->sum('quantity');
        $totalOut = $stockOut->sum('quantity');
        $netChange = $totalIn - $totalOut;

        $pdf = Pdf::loadView('admin.reports.stock_pdf', [
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'stockIn'    => $stockIn,
            'stockOut'   => $stockOut,
            'totalIn'    => $totalIn,
            'totalOut'   => $totalOut,
            'netChange'  => $netChange
        ]);

        return $pdf->download('stock-report-' . now()->format('Ymd-His') . '.pdf');
    }
}
