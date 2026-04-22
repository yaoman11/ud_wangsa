<?php

namespace App\Http\Controllers;

use App\Models\OrderItems;
use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Customer;
use App\Models\Products;
use App\Models\PublicOrder;
use App\Models\stockLog;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Orders::with('customer');

        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $sortPayment = $request->get('sort_payment');
        if ($request->filled('sort_payment') && in_array($sortPayment, ['cod', 'transfer'])) {
            $query->where('payment_method', $sortPayment);
        }

        $sort = $request->get('sort');
        $sortDate = $request->get('sort_date');
        
        if ($sort === 'asc') {
            $query->join('customers', 'orders.customers_id', '=', 'customers.id')
                  ->select('orders.*')
                  ->orderBy('customers.name', 'asc');
        } elseif ($sort === 'desc') {
            $query->join('customers', 'orders.customers_id', '=', 'customers.id')
                  ->select('orders.*')
                  ->orderBy('customers.name', 'desc');
        } elseif ($sortDate === 'asc') {
            $query->orderBy('order_date', 'asc');
        } elseif ($sortDate === 'desc') {
            $query->orderBy('order_date', 'desc');
        } else {
            $query->orderBy('order_date', 'desc');
        }

        $orders = $query->get();
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Products::with('masterProduct')->get();
        $publicOrders = PublicOrder::where('converted_to_order', false)->get();

        return view('admin.orders.create', compact('customers', 'products', 'publicOrders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customers_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date',
            'status' => 'required|in:processed,delivering,completed',
            'payment_method' => 'required|in:cod,transfer',
            'products' => 'required|array',
            'quantities' => 'required|array',
            'products.*' => 'exists:products,id',
            'quantities.*' => 'integer|min:1',
            'public_order_id' => 'nullable|exists:public_orders,id',
            'payment_proof' => $request->payment_method === 'transfer' ? 'required|image|mimes:jpg,jpeg,png|max:2048' : 'nullable',
        ]);

        DB::beginTransaction();

        try {
            do {
                $invoice = 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
            } while (Orders::where('invoice_number', $invoice)->exists());

            $totalPrice = 0;

            foreach ($request->products as $index => $product_id) {
                $product = Products::with('masterProduct')->findOrFail($product_id);
                $quantity = $request->quantities[$index];

                if ($product->stock < $quantity) {
                    throw new \Exception("Stock for product '{$product->masterProduct->name}' is not enough.");
                }

                $totalPrice += $product->price * $quantity;
            }

            $paymentProofPath = null;
            if ($request->hasFile('payment_proof')) {
                $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
            }

            $order = Orders::create([
                'invoice_number' => $invoice,
                'order_date' => $request->order_date,
                'delivery_date' => $request->delivery_date,
                'status' => $request->status,
                'total_price' => $totalPrice,
                'payment_method' => $request->payment_method,
                'payment_proof' => $paymentProofPath,
                'customers_id' => $request->customers_id,
                'public_order_id' => $request->public_order_id ?? null,
                'order_address' => $request->order_address,
                'order_phone' => $request->order_phone,
            ]);

            foreach ($request->products as $index => $product_id) {
                $product = Products::findOrFail($product_id);
                $quantity = $request->quantities[$index];

                OrderItems::create([
                    'orders_invoice_number' => $invoice,
                    'products_id' => $product_id,
                    'quantity' => $quantity,
                    'price' => $product->price
                ]);

                $product->decrement('stock', $quantity);
            }

            if ($request->public_order_id) {
                $publicOrder = PublicOrder::find($request->public_order_id);
                if ($publicOrder) {
                    $publicOrder->converted_to_order = true;
                    $publicOrder->save();
                }
            }

            foreach ($request->products as $index => $product_id) {
                $product = Products::findOrFail($product_id);
                $quantity = $request->quantities[$index];

                stockLog::create([
                    'product_id' => $product->id,
                    'type' => 'sale',
                    'quantity' => $quantity,
                    'before_stock' => $product->stock + $quantity,
                    'after_stock' => $product->stock,
                    'note' => 'Order placed: ' . $invoice,
                    'user_id' => auth()->id(),
                ]);
            }

            DB::commit();
            return redirect()->route('admin.orders.index')->with('success', 'Order created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Failed to create order: ' . $e->getMessage()]);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($invoice_number)
    {
        $order = Orders::with(['customer', 'orderItems.product.masterProduct'])->where('invoice_number', $invoice_number)->firstOrFail();
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($invoice_number)
    {
        $order = Orders::with('customer')->where('invoice_number', $invoice_number)->firstOrFail();
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $invoice_number)
    {
        $request->validate([
            'order_address' => 'required|string|max:255',
            'order_phone' => 'required|string|max:30',
            'status' => 'required|in:processed,delivering,completed',
        ]);

        $order = Orders::where('invoice_number', $invoice_number)->firstOrFail();
        $order->update([
            'order_address' => $request->order_address,
            'order_phone' => $request->order_phone,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Order status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($invoice_number)
    {
        $orders = Orders::where('invoice_number', $invoice_number)->firstOrFail();
        try {
            $orders->delete();
            return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.orders.index')->with('error', 'Failed to delete order: ' . $e->getMessage());
        }
    }
    public function transferred()
    {
        $orders = Orders::with('customer')
            ->where('payment_method', 'transfer')
            ->orderBy('order_date', 'desc')
            ->get();

        return view('admin.transferred_orders.index', compact('orders'));
    }
    public function editTransferred($invoice_number)
    {
        $order = Orders::with('customer')->where('invoice_number', $invoice_number)->firstOrFail();
        return view('admin.transferred_orders.edit', compact('order'));
    }
    public function updateTransferred(Request $request, $invoice_number)
    {
        $order = Orders::where('invoice_number', $invoice_number)->firstOrFail();

        $request->validate([
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $order->payment_proof = $path;
        }

        $order->save();

        return redirect()->route('admin.transferred_orders.index')->with('success', 'Payment proof updated successfully.');
    }
    public function deleteTransferred($invoice_number)
    {
        $order = Orders::where('invoice_number', $invoice_number)->firstOrFail();

        try {
            $order->delete();
            return redirect()->route('admin.transferred_orders.index')->with('success', 'Transferred order deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.transferred_orders.index')->with('error', 'Failed to delete transferred order: ' . $e->getMessage());
        }
    }
}
