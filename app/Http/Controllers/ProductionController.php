<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\Products;
use App\Models\ProductProduction;
use App\Models\StockLog;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function productProductions($productId)
    {
        $product = Products::with(['masterProduct', 'productProductions.production'])->findOrFail($productId);

        return view('admin.productions.product', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $product = Products::findOrFail($request->query('product_id'));
        return view('admin.productions.create', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'production_date' => 'required|date',
            'expired_date' => 'required|date|after_or_equal:production_date',
            'quantity' => 'required|integer|min:1',
        ]);

        $production = Production::create([
            'production_date' => $request->production_date,
        ]);

        ProductProduction::create([
            'product_id' => $request->product_id,
            'production_id' => $production->id,
            'quantity' => $request->quantity,
            'expired_date' => $request->expired_date,
        ]);

        $product = Products::find($request->product_id);
        $product->stock += $request->quantity;
        $product->save();

        StockLog::create([
            'product_id' => $product->id,
            'type' => 'production',
            'quantity' => $request->quantity,
            'before_stock' => $product->stock - $request->quantity,
            'after_stock' => $product->stock,
            'note' => 'Production added',
            'user_id' => auth()->id() ?? null,
        ]);

        if (!$production || !$product) {
            return redirect()->route('admin.productions.product', $product->id)->with('error', 'Failed to add production.');
        }
        return redirect()->route('admin.productions.product', $product->id)->with('success', 'Production added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Production $production)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Production $production)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Production $production)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * Only deletes the production history record, does not affect stock.
     */
    public function destroy($id)
    {
        $productionItem = ProductProduction::findOrFail($id);
        $product = $productionItem->product;

        $productionItem->delete();

        return redirect()->back()->with('success', 'Production history deleted successfully.');
    }
}
