<?php

namespace App\Http\Controllers;

use App\Models\PublicOrder;
use Illuminate\Http\Request;

class PublicOrderController extends Controller
{
    /**
     * Display company profile / landing page.
     */
    public function home()
    {
        return view('public.index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = PublicOrder::latest()->where('converted_to_order', false)->get();
        return view('admin.public_orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('public.order_form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

        PublicOrder::create($request->only('name', 'phone_number', 'converted_to_order'));

        return redirect()->back()->with('success', 'Pesanan Anda telah tercatat. Admin akan menghubungi Anda.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PublicOrder $publicOrder)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PublicOrder $publicOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PublicOrder $publicOrder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PublicOrder $publicOrder)
    {
        try {
            $publicOrder->delete();
            return redirect()->route('admin.public_orders.index')->with('success', 'Permintaan order berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.public_orders.index')->with('error', 'Gagal menghapus permintaan order.');
        }
    }
}
