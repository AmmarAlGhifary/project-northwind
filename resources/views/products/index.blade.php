<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .discontinued-row {
            background-color: #f8f9fa !important;
            color: #6c757d;
        }
        .discontinued-row strong {
            text-decoration: line-through;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Produk</h2>
            <div>
                <a href="{{ url('/') }}" class="btn btn-secondary me-2">← Home</a>
                <a href="{{ route('produk.create') }}" class="btn btn-success">+ Tambah Produk</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif
        @error('error')
            <div class="alert alert-danger shadow-sm">{{ $message }}</div>
        @enderror

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Unit</th>
                            <th class="text-end">Harga (IDR)</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $p)
                        <tr class="{{ $p->discontinued == 1 ? 'discontinued-row' : '' }}">
                            <td>{{ $p->product_code }}</td>
                            <td>
                                <strong>{{ $p->product_name }}</strong>
                                @if($p->discontinued == 1)
                                    <span class="badge bg-danger ms-2" style="text-decoration: none;">Discontinued</span>
                                @endif
                                <br>
                                <small class="text-muted">{{ Str::limit($p->description, 40) }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $p->discontinued ? 'bg-secondary' : 'bg-info text-dark' }}">
                                    {{ $p->category }}
                                </span>
                            </td>
                            <td>{{ $p->quantity_per_unit }}</td>
                            <td class="text-end fw-bold">
                                Rp {{ number_format($p->list_price, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>
</body>
</html>
