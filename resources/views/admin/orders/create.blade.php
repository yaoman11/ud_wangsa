@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h1>Add New Order</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.orders.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="public_order_id" class="form-label">Order Request</label>
                <select name="public_order_id" id="public_order_id" class="form-control">
                    <option value="">-- Select Public Order Request --</option>
                    @foreach($publicOrders as $req)
                        <option value="{{ $req->id }}">
                            Request #{{ $req->id }} - {{ $req->name }} ({{ $req->phone_number }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="customers_id" class="form-label">Customer</label>
                <select name="customers_id" id="customers_id" class="form-control">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="customers_id" id="customers_id_hidden">
                <button type="button" id="openAddCustomerBtn" class="btn btn-sm btn-success" data-bs-toggle="modal"
                    data-bs-target="#quickAddCustomerModal">
                    + Add New Customer
                </button>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="order_phone" id="order_phone" class="form-control" value="" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" name="order_address" id="order_address" class="form-control" value="" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Products Ordered</label>
                <div id="product-list">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <select name="products[]" class="form-control" required>
                                <option value="">-- Select Product --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->masterProduct->name }} - Rp.{{ number_format($product->price) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="number" name="quantities[]" class="form-control" placeholder="Quantity" min="1"
                                required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remove-product">X</button>
                        </div>
                    </div>
                </div>
                <button type="button" id="add-product" class="btn btn-sm btn-secondary mt-2">+ Add Product</button>
            </div>

            <div class="mb-3">
                <label for="order_date" class="form-label">Order Date</label>
                <input type="date" name="order_date" id="order_date" class="form-control" value="{{ date('Y-m-d') }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="delivery_date" class="form-label">Delivery Date</label>
                <input type="date" name="delivery_date" id="delivery_date" class="form-control">
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Order Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="processed">Processed</option>
                    <option value="delivering">Delivering</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                    <option value="cod">COD</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>

            <div class="mb-3 d-none" id="payment_proof_wrapper">
                <label for="payment_proof" class="form-label">Upload Payment Proof</label>
                <input type="file" name="payment_proof" id="payment_proof" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Create Order</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back</a>
        </form>
        <div class="modal fade" id="quickAddCustomerModal" tabindex="-1" aria-labelledby="quickAddCustomerModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="quickAddCustomerModalLabel">Add New Customer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="quickAddCustomerForm">
                            @csrf
                            <div class="mb-3">
                                <label for="new_customer_name" class="form-label">Name</label>
                                <input type="text" id="new_customer_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_customer_phone" class="form-label">Phone</label>
                                <input type="text" id="new_customer_phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_customer_address" class="form-label">Address</label>
                                <textarea id="new_customer_address" class="form-control" rows="2" required></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="saveCustomerBtn">Save Customer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const customers = @json($customers);
        const publicOrders = @json($publicOrders);
        const products = @json($products);

        const customerSelect = document.getElementById('customers_id');
        const customerHidden = document.getElementById('customers_id_hidden');
        const publicOrderSelect = document.getElementById('public_order_id');

        const phoneField = document.getElementById('order_phone');
        const addressField = document.getElementById('order_address');

        customerSelect.addEventListener('change', function () {
            const selected = customers.find(c => c.id == this.value);
            phoneField.value = selected ? selected.phone : '';
            addressField.value = selected ? selected.address : '';

            customerHidden.value = this.value;
            publicOrderSelect.disabled = !!this.value;
        });

        const paymentMethodSelect = document.getElementById('payment_method');
        const paymentProofWrapper = document.getElementById('payment_proof_wrapper');

        paymentMethodSelect.addEventListener('change', function () {
            if (this.value === 'transfer') {
                paymentProofWrapper.classList.remove('d-none');
            } else {
                paymentProofWrapper.classList.add('d-none');
                document.getElementById('payment_proof').value = "";
            }
        });

        const openAddCustomerBtn = document.getElementById('openAddCustomerBtn');
        const saveCustomerBtn = document.getElementById('saveCustomerBtn');
        const customerForm = document.getElementById('quickAddCustomerForm');

        publicOrderSelect.addEventListener('change', function () {
            const selected = publicOrders.find(po => po.id == this.value);

            if (selected) {
                phoneField.value = selected.phone_number;

                const matchedCustomer = customers.find(c =>
                    c.name.toLowerCase() === selected.name.toLowerCase() ||
                    c.phone === selected.phone_number
                );

                if (matchedCustomer) {
                    customerSelect.value = matchedCustomer.id;
                    customerHidden.value = matchedCustomer.id;
                    phoneField.value = matchedCustomer.phone;
                    addressField.value = matchedCustomer.address;
                    customerSelect.disabled = true;
                    openAddCustomerBtn.disabled = true;
                } else {
                    customerSelect.value = "";
                    customerHidden.value = "";
                    customerSelect.disabled = true;

                    document.getElementById('new_customer_name').value = selected.name;
                    document.getElementById('new_customer_phone').value = selected.phone_number;
                    document.getElementById('new_customer_address').value = "";

                    openAddCustomerBtn.disabled = false;

                    new bootstrap.Modal(document.getElementById('quickAddCustomerModal')).show();
                }
            } else {
                phoneField.value = '';
                addressField.value = '';
                customerSelect.value = "";
                customerHidden.value = "";
                customerSelect.disabled = false;
                customerForm.reset();
                openAddCustomerBtn.disabled = false;
            }
        });

        document.getElementById('add-product').addEventListener('click', function () {
            const wrapper = document.createElement('div');
            wrapper.classList.add('row', 'mb-2');
            wrapper.innerHTML = `
                                                                                <div class="col-md-6">
                                                                                    <select name="products[]" class="form-control" required>
                                                                                        <option value="">-- Select Product --</option>
                                                                                        ${products.map(p => `<option value="${p.id}">${p.master_product.name} - Rp.${parseInt(p.price).toLocaleString()}</option>`).join('')}
                                                                                    </select>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <input type="number" name="quantities[]" class="form-control" placeholder="Quantity" min="1" required>
                                                                                </div>
                                                                                <div class="col-md-2">
                                                                                    <button type="button" class="btn btn-danger remove-product">X</button>
                                                                                </div>
                                                                            `;
            document.getElementById('product-list').appendChild(wrapper);
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-product')) {
                e.target.closest('.row').remove();
            }
        });

        document.getElementById('saveCustomerBtn').addEventListener('click', function () {
            const name = document.getElementById('new_customer_name').value;
            const phone = document.getElementById('new_customer_phone').value;
            const address = document.getElementById('new_customer_address').value;

            if (!name || !phone || !address) {
                alert("Please fill all fields!");
                return;
            }

            fetch("{{ route('admin.customers.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ name, phone, address })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.id) {
                        const option = new Option(data.name, data.id, true, true);
                        customerSelect.add(option);
                        customerSelect.value = data.id;
                        customerHidden.value = data.id;

                        phoneField.value = data.phone;
                        addressField.value = data.address;

                        const modal = bootstrap.Modal.getInstance(document.getElementById('quickAddCustomerModal'));
                        modal.hide();
                        customerForm.reset();
                    } else {
                        alert("Failed to save customer!");
                    }
                })
                .catch(() => alert("Server error!"));
        });
    </script>
@endpush