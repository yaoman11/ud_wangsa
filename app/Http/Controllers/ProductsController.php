<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\MasterProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Products::with('masterProduct')
            ->when($search, function ($query, $search) {
                $query->whereHas('masterProduct', function ($q) use ($search) {
                    $q->where('name', 'LIKE', '%' . $search . '%');
                });
            })
            ->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $masterProducts = MasterProduct::all();
        return view('admin.products.create', compact('masterProducts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'master_product_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $masterProduct = MasterProduct::firstOrCreate([
                'name' => $request->master_product_name
            ]);
            $product = new Products();
            $product->master_product_id = $masterProduct->id;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->stock = $request->stock;

            if ($request->hasFile('image_path')) {
                $imagePath = $request->file('image_path')->store('products', 'public');
                $product->image_path = $imagePath;
            }

            $product->save();

            return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to create product: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $products)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Products::findOrFail($id);
        $masterProducts = MasterProduct::all();
        return view('admin.products.edit', compact('product', 'masterProducts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'master_product_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $products = Products::findOrFail($id);
            $products->masterProduct->name = $request->master_product_name;
            $products->masterProduct->save();
            $products->description = $request->description;
            $products->price = $request->price;

            if ($request->hasFile('image_path')) {
                if ($products->image_path && Storage::disk('public')->exists($products->image_path)) {
                    Storage::disk('public')->delete($products->image_path);
                }
                $products->image_path = $request->file('image_path')->store('products', 'public');
            }

            $products->save();

            return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to update product: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $products = Products::where('id', $id)->firstOrFail();
        try {
            if ($products->image_path && Storage::disk('public')->exists($products->image_path)) {
                Storage::disk('public')->delete($products->image_path);
            }
            $products->delete();
            return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.products.index')->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }
}