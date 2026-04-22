<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockLog;
use App\Models\Products;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class StockLogController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : null;

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : null;

        $productId = $request->product_id;

        $logs = StockLog::with('product.masterProduct', 'user')
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->when($productId, function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->orderBy('id', 'desc')
            ->paginate(30);

        $products = Products::with('masterProduct')->get();

        if ($productId) {
            $latestStocks = Products::with('masterProduct')->where('id', $productId)->get();
        } else {
            $productIdsWithLogs = $logs->pluck('product_id')->unique();
            $latestStocks = Products::with('masterProduct')->whereIn('id', $productIdsWithLogs)->get();
        }

        return view('admin.stock_reports.index', compact('logs', 'startDate', 'endDate', 'products', 'productId', 'latestStocks'));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : null;

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : null;

        $productId = $request->product_id;

        $logs = StockLog::with('product.masterProduct', 'user')
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->when($productId, function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->orderBy('id', 'desc')
            ->get();

        $selectedProduct = $productId ? Products::with('masterProduct')->find($productId) : null;

        if ($productId) {
            $latestStocks = Products::with('masterProduct')->where('id', $productId)->get();
        } else {
            $productIdsWithLogs = $logs->pluck('product_id')->unique();
            $latestStocks = Products::with('masterProduct')->whereIn('id', $productIdsWithLogs)->get();
        }

        $pdf = Pdf::loadView('admin.stock_reports.pdf', [
            'logs' => $logs,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedProduct' => $selectedProduct,
            'latestStocks' => $latestStocks
        ])->setPaper('A4', 'portrait');

        return $pdf->download('Stock_Report_' . now()->format('Ymd_His') . '.pdf');
    }

    public static function record($product_id, $type, $quantity, $note = null)
    {
        $product = Products::findOrFail($product_id);

        $before = $product->stock;

        if ($type === 'increase') {
            $product->stock += $quantity;
        } else {
            $product->stock -= $quantity;
        }

        $product->save();

        StockLog::create([
            'product_id' => $product_id,
            'type' => $type,
            'quantity' => $quantity,
            'before_stock' => $before,
            'after_stock' => $product->stock,
            'note' => $note,
            'user_id' => auth()->id(),
        ]);
    }
}
