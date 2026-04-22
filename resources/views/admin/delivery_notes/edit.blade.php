@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h2 class="mb-4">Edit Delivery Note</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.delivery_notes.update', $note->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Delivery Date</label>
                <input type="date" name="delivery_date" class="form-control"
                    value="{{ old('delivery_date', $note->delivery_date) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Courier</label>
                <select name="courier_id" class="form-control" required>
                    <option value="">-- Select Courier --</option>
                    @foreach($couriers as $courier)
                        <option value="{{ $courier->id }}" {{ $note->courier_id == $courier->id ? 'selected' : '' }}>
                            {{ $courier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Note</button>
                <a href="{{ route('admin.delivery_notes.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection