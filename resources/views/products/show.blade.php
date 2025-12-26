<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk - {{ $product->product_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Detail Produk</h2>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">← Kembali ke List</a>
        </div>

        @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif

        @error('error')
        <div class="alert alert-danger shadow-sm">
            <strong>Error!</strong> {{ $message }}
        </div>
        @enderror

        <div class="card shadow-sm border-0">
            <div class="card-header {{ $product->discontinued ? 'bg-secondary' : 'bg-primary' }} text-white p-3">
                <h4 class="mb-0">
                    {{ $product->product_name }}
                    @if($product->discontinued)
                    <span class="badge bg-dark ms-2">Discontinued</span>
                    @endif
                </h4>
            </div>

            <div class="card-body p-4">
                <div class="row">
                    {{-- LEFT COLUMN: Basic Info --}}
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th class="w-50 text-muted">Kode Produk</th>
                                <td class="fw-bold">{{ $product->product_code }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Kategori</th>
                                <td><span class="badge bg-info text-dark">{{ $product->category }}</span></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Unit Kemasan</th>
                                <td>{{ $product->quantity_per_unit ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border">
                            <h6 class="text-muted mb-3">Informasi Harga</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Harga Beli (Standard Cost):</span>
                                <span class="fw-bold">Rp {{ number_format($product->standard_cost, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Harga Jual (List Price):</span>
                                <h4 class="text-success mb-0 fw-bold">Rp {{ number_format($product->list_price, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold text-muted">Deskripsi</h5>
                <p class="lead fs-6">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>

            </div>

            <div class="card-footer bg-white p-3 d-flex justify-content-end gap-2">
                <a href="{{ route('produk.edit', $product->id) }}" class="btn btn-warning px-4">Edit Produk</a>

                <form action="{{ route('produk.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
