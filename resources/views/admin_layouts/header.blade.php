<!-- resources/views/layouts/header.blade.php -->
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>

            @if(auth()->user()->role === 'admin')
                <li class="nav-item d-none d-md-block"><a href="{{ route('admin.public_orders.index') }}"
                        class="nav-link">Order Requests</a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('admin.customers.index') }}"
                        class="nav-link">Customers</a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('admin.products.index') }}"
                        class="nav-link">Products</a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('admin.orders.index') }}"
                        class="nav-link">Orders</a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('admin.delivery_notes.index') }}"
                        class="nav-link">Delivery Notes</a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('admin.transferred_orders.index') }}"
                        class="nav-link">Transferred Orders</a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('admin.stock_reports.index') }}"
                        class="nav-link">Stock Reports</a></li>
                <li class="nav-item d-none d-md-block"><a href="{{ route('admin.reports.sales') }}"
                        class="nav-link">Sales Reports</a></li>

            @elseif(auth()->user()->role === 'kurir')
                <li class="nav-item d-none d-md-block">
                    <a href="{{ route('admin.delivery_notes.index') }}" class="nav-link">Delivery Notes</a>
                </li>
            @endif
        </ul>

        <ul class="navbar-nav ms-auto">
            @auth
                <li class="nav-item">
                    <span class="nav-link">Welcome, {{ Auth::user()->name }}</span>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link"
                            style="border: none; background: none;">Logout</button>
                    </form>
                </li>
            @else
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
            @endauth
        </ul>
    </div>
</nav>