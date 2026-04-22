@extends('admin_layouts.admin')

@section('content')
    <div class="container">
        <h2 class="mb-4">Upload Proof for Order: {{ $order->invoice_number }}</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.delivery_notes.uploadProof', [$note->id, $order->invoice_number]) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="status" class="form-label">Delivery Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="">-- Select Status --</option>
                            <option value="delivered">Delivered</option>
                        </select>
                        @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="proof_image" class="form-label">Proof Image</label>
                        <input type="file" name="proof_image" id="proof_image" class="form-control" accept="image/*"
                            disabled required>
                    </div>

                    <div class="mb-3">
                        @if(!empty($order->pivot->proof_image))
                            <p>Current proof:</p>
                            <img src="{{ asset('storage/' . $order->pivot->proof_image) }}" class="img-thumbnail" width="220">
                        @endif
                        <img id="preview" src="#" alt="Preview" class="d-none img-thumbnail mt-2" width="220">
                    </div>

                    <button id="uploadBtn" type="submit" class="btn btn-success" disabled>Upload</button>
                    <a href="{{ route('admin.delivery_notes.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const statusSelect = document.getElementById('status');
        const fileInput = document.getElementById('proof_image');
        const uploadBtn = document.getElementById('uploadBtn');

        statusSelect.addEventListener('change', function () {
            if (this.value === 'delivered') {
                fileInput.disabled = false;
                uploadBtn.disabled = false;
            } else {
                fileInput.disabled = true;
                uploadBtn.disabled = true;
                fileInput.value = "";
            }
        });

        document.getElementById('proof_image').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (ev) {
                const img = document.getElementById('preview');
                img.src = ev.target.result;
                img.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush