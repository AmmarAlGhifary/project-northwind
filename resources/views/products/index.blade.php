<!DOCTYPE html>
<html>
<head>
    <title>Data Produk - Northwind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .discontinued-row {
            background-color: #f8f9fa !important;
            color: #adb5bd;
        }
        .discontinued-row strong {
            text-decoration: line-through;
            color: #6c757d;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Daftar Produk</h2>
            <div>
                <a href="{{ url('/') }}" class="btn btn-secondary me-2">← Home</a>
                <a href="{{ route('produk.export') }}" class="btn btn-success me-2 shadow-sm">
                     <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
                <a href="{{ route('produk.create') }}" class="btn btn-primary shadow-sm">+ Tambah Produk</a>
            </div>
        </div>

        {{-- ALERTS --}}
        @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif
        @error('error')
        <div class="alert alert-danger shadow-sm">{{ $message }}</div>
        @enderror

        {{-- TABLE CARD --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Unit</th>
                            <th class="text-end">Harga (IDR)</th>
                            <th class="text-center" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $p)
                        <tr class="{{ $p->discontinued == 1 ? 'discontinued-row' : '' }}">
                            <td class="ps-4">{{ $p->product_code }}</td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <strong>{{ $p->product_name }}</strong>
                                    @if($p->discontinued == 1)
                                    <span class="badge bg-danger ms-2" style="font-size: 0.7em;">Discontinued</span>
                                    @endif
                                </div>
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
                                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('produk.show', $p->id) }}" class="btn btn-info btn-sm text-white shadow-sm" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-warning btn-sm shadow-sm" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>
</body>
</html>
