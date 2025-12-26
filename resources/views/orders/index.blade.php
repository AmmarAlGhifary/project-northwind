<!DOCTYPE html>
<html>
<head>
    <title>Data Orders - Northwind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Orders</h2>
            <div>
                <a href="{{ url('/') }}" class="btn btn-secondary me-2">← Home</a>
                <a href="{{ route('orders.export') }}" class="btn btn-success me-2 shadow-sm">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
                <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Tambah Order</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form class="d-flex" method="GET" action="{{ route('orders.index') }}">
                    <input class="form-control me-2" type="search" name="search"
                           placeholder="Cari berdasarkan nama customer atau employee..."
                           value="{{ request('search') }}">
                    <button class="btn btn-primary px-4" type="submit">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Customer</th>
                            <th>Employee</th>
                            <th>Tanggal</th>
                            <th>Shipper</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td class="ps-3 fw-bold">#{{ $order->id }}</td>

                            <td>
                                <strong>{{ optional($order->customer)->company ?? 'N/A' }}</strong><br>
                                <small class="text-muted">{{ optional($order->customer)->first_name }}</small>
                            </td>

                            <td>
                                {{ optional($order->employee)->first_name }} {{ optional($order->employee)->last_name }}
                            </td>

                            <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>

                            <td>
                                <span class="text-secondary">
                                    <i class="bi bi-truck"></i>
                                    {{ optional($order->shipper)->company ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                @php
                                $status = optional($order->orderStatus)->status_name ?? 'Unknown';
                                $badgeClass = match($status) {
                                    'New' => 'bg-primary',
                                    'Invoiced' => 'bg-info text-dark',
                                    'Shipped' => 'bg-success',
                                    'Closed' => 'bg-secondary',
                                    default => 'bg-light text-dark border'
                                };
                                @endphp
                                <span class="badge {{ $badgeClass }} rounded-pill px-3">{{ $status }}</span>
                            </td>

                            <td class="text-center">
                                <form action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus order ini? Semua item di dalamnya juga akan terhapus.');">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                    <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                        @if($orders->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Tidak ada data order ditemukan.
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>

    </div>
</body>
</html>
