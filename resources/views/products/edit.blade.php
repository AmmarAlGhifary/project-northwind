<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Edit Produk: {{ $product->product_name }}</h4>
            </div>
            <div class="card-body">

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('produk.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kode Produk</label>
                            <input type="text" name="product_code" class="form-control"
                                   value="{{ old('product_code', $product->product_code) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="product_name" class="form-control"
                                   value="{{ old('product_name', $product->product_name) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <input type="text" name="category" class="form-control"
                                   value="{{ old('category', $product->category) }}" required>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold">Unit Kemasan</label>
                            <input type="text" name="quantity_per_unit" class="form-control"
                                   value="{{ old('quantity_per_unit', $product->quantity_per_unit) }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Harga Beli (Standard Cost)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="standard_cost" class="form-control rupiah-input"
                                       value="{{ number_format($product->standard_cost, 0, ',', '.') }}">
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Harga Jual (List Price)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="list_price" class="form-control rupiah-input"
                                       value="{{ number_format($product->list_price, 0, ',', '.') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch p-3 border rounded bg-white">
                            {{-- Hidden input ensures '0' is sent if unchecked (optional, but controller handles it) --}}
                            <input type="checkbox" class="form-check-input" id="discontinuedSwitch" name="discontinued" value="1"
                                {{ $product->discontinued == 1 ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-danger" for="discontinuedSwitch">
                                Discontinued (Stop Menjual Produk Ini)
                            </label>
                            <div class="form-text">
                                Jika aktif, produk ini tidak akan dihapus tapi tidak bisa dibeli lagi.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning px-4">Update Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const rupiahInputs = document.querySelectorAll('.rupiah-input');
        rupiahInputs.forEach(input => {
            input.addEventListener('keyup', function(e) {
                let number_string = this.value.replace(/[^,\d]/g, '').toString();
                let split = number_string.split(',');
                let sisa = split[0].length % 3;
                let rupiah = split[0].substr(0, sisa);
                let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }
                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                this.value = rupiah;
            });
        });
    </script>
</body>
</html>
