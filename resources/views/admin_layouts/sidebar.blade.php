<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <span class="brand-text fw-light">UD WANGSA JAYA FOOD</span>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column">

                @if(auth()->user()->role === 'admin')
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.public_orders.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-cart"></i>
                            <p>Order Requests</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.customers.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-person"></i>
                            <p>Customer</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.products.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-basket"></i>
                            <p>Product</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.orders.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Orders</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.delivery_notes.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-file-earmark-text"></i>
                            <p>Delivery Notes</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.transferred_orders.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-currency-dollar"></i>
                            <p>Transferred Orders</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.stock_reports.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-bar-chart"></i>
                            <p>Stock Reports</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.reports.sales') }}" class="nav-link active">
                            <i class="nav-icon bi bi-graph-up"></i>
                            <p>Sales Reports</p>
                        </a>
                    </li>

                @elseif(auth()->user()->role === 'kurir')
                    <li class="nav-item menu-open">
                        <a href="{{ route('admin.delivery_notes.index') }}" class="nav-link active">
                            <i class="nav-icon bi bi-file-earmark-text"></i>
                            <p>Delivery Notes</p>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>