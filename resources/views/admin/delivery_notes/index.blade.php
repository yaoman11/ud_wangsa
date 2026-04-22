@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h2 class="mb-4">Delivery Notes</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            @if(auth()->user()->role !== 'kurir')
                <a href="{{ route('admin.delivery_notes.create') }}" class="btn btn-sm btn-success">
                    + Add Delivery Note
                </a>
            @endif
        </div>

        @forelse($notes as $date => $deliveryNotes)
            <div class="d-flex justify-content-between align-items-center mt-4">
                <h5>Delivery Date: {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</h5>
                @if(auth()->user()->role !== 'kurir')
                    <form action="{{ route('admin.delivery_notes.destroy', $deliveryNotes->first()->id) }}" method="POST"
                        onsubmit="return confirm('Yakin hapus seluruh delivery note untuk tanggal ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete Note</button>
                    </form>
                @endif
            </div>

            <table class="table table-bordered mt-2">
                <thead class="table-light">
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Courier</th>
                        <th>Status</th>
                        <th>Proof</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($deliveryNotes as $note)
                        @foreach($note->orders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.delivery_notes.show', $note) }}">
                                        {{ $order->invoice_number }}
                                    </a>
                                </td>
                                <td>{{ $order->customer->name }}</td>
                                <td>{{ $order->order_address }}</td>
                                <td>{{ $note->courier->name ?? '-' }}</td>
                                <td>
                                    <span class="badge 
                                        {{ $order->pivot->status == 'pending' ? 'bg-secondary' : 'bg-success' }}">
                                        {{ ucfirst($order->pivot->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($order->pivot->proof_image)
                                        <img src="{{ asset('storage/' . $order->pivot->proof_image) }}" alt="Proof" width="120"
                                            class="img-thumbnail">
                                    @else
                                        <span class="text-muted">No proof yet</span>
                                    @endif
                                </td>
                                <td>
                                    @if(auth()->user()->role !== 'kurir')
                                        <a href="{{ route('admin.delivery_notes.edit', $note->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.delivery_notes.detachOrder', [$note->id, $order->invoice_number]) }}"
                                            method="POST" style="display:inline"
                                            onsubmit="return confirm('Hapus order ini dari delivery note?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-warning">Remove Order</button>
                                        </form>
                                    @else
                                        @if($order->pivot->proof_image && $order->pivot->status == 'delivered')
                                            <button class="btn btn-sm btn-secondary" disabled>
                                                Proof Uploaded
                                            </button>
                                        @else
                                            <a href="{{ route('admin.delivery_notes.proof', [$note->id, $order->invoice_number]) }}"
                                                class="btn btn-sm btn-success">
                                                Upload Proof
                                            </a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @empty
            <div class="alert alert-info mt-4">
                <i class="bi bi-info-circle me-2"></i>There are no delivery notes available.
            </div>
        @endforelse
    </div>
@endsection