<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use App\Models\Orders;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeliveryNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notes = DeliveryNote::with(['orders.customer', 'courier'])
            ->orderBy('delivery_date', 'asc')
            ->get()
            ->groupBy('delivery_date');

        return view('admin.delivery_notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->role === 'kurir') {
            abort(403, 'Kurir tidak bisa membuat delivery note.');
        }

        $orders = Orders::with('customer')
            ->whereDoesntHave('deliveryNote')
            ->orderBy('delivery_date', 'asc')
            ->get();

        $couriers = User::where('role', 'kurir')->get();

        return view('admin.delivery_notes.create', compact('orders', 'couriers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role === 'kurir') {
            abort(403, 'Kurir tidak bisa membuat delivery note.');
        }

        $request->validate([
            'orders' => 'required|array|min:1',
            'courier_id' => 'required|exists:users,id',
        ]);

        $firstOrder = Orders::where('invoice_number', $request->orders[0])->firstOrFail();
        $deliveryDate = $firstOrder->delivery_date;

        foreach ($request->orders as $invoice) {
            $order = Orders::where('invoice_number', $invoice)->first();
            if ($order->delivery_date != $deliveryDate) {
                return back()->withErrors(['orders' => 'Semua order harus memiliki delivery date yang sama untuk dibuat dalam 1 delivery note.']);
            }
        }

        $deliveryNote = DeliveryNote::create([
            'courier_id' => $request->courier_id,
            'delivery_date' => $deliveryDate,
        ]);

        $deliveryNote->orders()->attach($request->orders);

        return redirect()->route('admin.delivery_notes.index')
            ->with('success', 'Delivery note created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(DeliveryNote $note)
    {
        $note->load('orders.customer', 'courier');
        return view('admin.delivery_notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DeliveryNote $note)
    {
        if (auth()->user()->role === 'kurir') {
            abort(403, 'Kurir tidak bisa mengedit delivery note.');
        }

        $note->load('orders.customer', 'courier');
        $couriers = User::where('role', 'kurir')->get();

        return view('admin.delivery_notes.edit', compact('note', 'couriers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DeliveryNote $note)
    {
        if (auth()->user()->role === 'kurir') {
            abort(403, 'Kurir tidak bisa mengupdate delivery note.');
        }

        $request->validate([
            'delivery_date' => 'required|date',
        ]);

        $note->update($request->only('delivery_date'));

        return redirect()->route('admin.delivery_notes.index')
            ->with('success', 'Delivery Note updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeliveryNote $note)
    {
        if (auth()->user()->role === 'kurir') {
            abort(403, 'Kurir tidak bisa menghapus delivery note.');
        }

        $note->delete();

        return redirect()->route('admin.delivery_notes.index')
            ->with('success', 'Delivery Note deleted successfully!');
    }
    
    public function detachOrder($noteId, $invoice)
    {
        if (auth()->user()->role === 'kurir') {
            abort(403, 'Kurir tidak bisa menghapus order dari delivery note.');
        }

        $note = DeliveryNote::findOrFail($noteId);
        $note->orders()->detach($invoice);

        return redirect()->route('admin.delivery_notes.index')
            ->with('success', 'Order berhasil dihapus dari delivery note.');
    }

    public function proofForm(DeliveryNote $note, $invoice)
    {
        if (auth()->user()->role !== 'kurir') {
            abort(403, 'Only courier can upload proof.');
        }

        $order = Orders::where('invoice_number', $invoice)->firstOrFail();

        if (! $note->orders()->where('orders.invoice_number', $order->invoice_number)->exists()) {
            abort(404, 'Order not found in this delivery note.');
        }

        return view('admin.delivery_notes.proof', compact('note', 'order'));
    }

    public function uploadProof(Request $request, DeliveryNote $note, $invoice)
    {
        if (auth()->user()->role !== 'kurir') {
            abort(403, 'Only courier can upload proof.');
        }

        $request->validate([
            'status' => 'required|in:delivered',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $order = Orders::where('invoice_number', $invoice)->firstOrFail();

        if (! $note->orders()->where('orders.invoice_number', $order->invoice_number)->exists()) {
            return redirect()->back()->with('error', 'Order not linked to this delivery note.');
        }

        $path = $request->file('proof_image')->store('proofs', 'public');

        $old = $note->orders()->where('orders.invoice_number', $order->invoice_number)->first()->pivot->proof_image ?? null;
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }

        $note->orders()->updateExistingPivot($order->invoice_number, [
            'proof_image' => $path,
            'status' => 'delivered',
        ]);

        return redirect()->route('admin.delivery_notes.index')->with('success', 'Proof uploaded.');
    }
}
