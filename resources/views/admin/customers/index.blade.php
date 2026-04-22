@extends('admin_layouts.admin')

@section('content')
    <style>
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Customer List</h1>
            <a href="{{ route('admin.customers.create') }}" class="btn btn-sm btn-success ms-auto">+ Add New Customer</a>
        </div>
        
        <form method="GET" action="{{ route('admin.customers.index') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by customer name..."
                    value="{{ request('search') }}">
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>
                            <div class="d-flex align-items-center gap-2">
                                <span>Name</span>
                                <select class="form-select form-select-sm" style="width: auto; font-size: 0.875rem;" 
                                        onchange="window.location.href='{{ route('admin.customers.index') }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)), sort: this.value}).toString()">
                                    <option value="">Sort</option>
                                    <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>A - Z</option>
                                    <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Z - A</option>
                                </select>
                            </div>
                        </th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $index => $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customer->name ?? 'Unknown Customer' }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->address }}</td>
                            <td>
                                <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm btn-primary">
                                    Edit
                                </a>
                                <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-outline-dark btn-sm">
                                    View Orders
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="alert alert-info mb-0">No customers found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection