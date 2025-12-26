<!DOCTYPE html>
<html>
<head>
    <title>Detail Order #{{ $order->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Order #{{ $order->id }}</h2>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        {{-- 1. ORDER INFORMATION CARD --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-white">
                <strong>Informasi Order</strong>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md">
                        <small class="text-muted">Customer</small><br>
                        <strong>{{ optional($order->customer)->company ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md">
                        <small class="text-muted">Employee</small><br>
                        <strong>{{ optional($order->employee)->first_name }} {{ optional($order->employee)->last_name }}</strong>
                    </div>
                    <div class="col-md">
                        <small class="text-muted">Tanggal</small><br>
                        <strong>{{ \Carbon\Carbon::parse($order->order_date)->format('d F Y') }}</strong>
                    </div>
                    <div class="col-md">
                        <small class="text-muted">Shipper</small><br>
                        <strong>{{ optional($order->shipper)->company ?? 'N/A' }}</strong>
                    </div>

                    {{-- NEW STATUS FIELD --}}
                    <div class="col-md text-center">
                        <small class="text-muted">Status</small><br>
                        @php
                            $status = optional($order->orderStatus)->status_name ?? 'Unknown';
                            $badgeClass = match($status) {
                                'New' => 'bg-primary',
                                'Invoiced' => 'bg-warning text-dark',
                                'Shipped' => 'bg-success',
                                'Closed' => 'bg-secondary',
                                default => 'bg-light text-dark border'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} fs-6">{{ $status }}</span>
                    </div>

                </div>
            </div>
        </div>

        {{-- 2. ADD PRODUCT FORM (With Rupiah) --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-white">
                <strong>Tambah Produk</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.details.store', $order->id) }}" method="POST" class="row g-3">
                    @csrf

                    {{-- Product Dropdown --}}
                    <div class="col-md-6">
                        <select name="product_id" class="form-select" required>
                            <option value="">Pilih Produk...</option>
                            @foreach($products as $p)
                                {{-- CONVERSION: Price * 15500 --}}
                                <option value="{{ $p->id }}">
                                    {{ $p->product_name }} (Rp {{ number_format($p->list_price * 15500, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Quantity Input --}}
                    <div class="col-md-3">
                        <input type="number" name="quantity" class="form-control" placeholder="Qty" min="1" value="1" required>
                    </div>

                    {{-- Submit Button --}}
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Tambah ke Order</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- 3. ORDER DETAILS TABLE (With Rupiah) --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>Item Produk</strong>
            </div>
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Produk</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp

                    @forelse($order->orderDetails as $detail)
                        @php
                            $priceIDR = $detail->unit_price * 15500;
                            $subtotal = $detail->quantity * $priceIDR;
                            $grandTotal += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                {{ optional($detail->product)->product_name ?? 'Produk Terhapus' }}
                            </td>

                            <td class="text-center">{{ intval($detail->quantity) }}</td>

                            {{-- Format: 0 decimals, comma for decimal separator, dot for thousands --}}
                            <td class="text-end">Rp {{ number_format($priceIDR, 0, ',', '.') }}</td>

                            <td class="text-end fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted p-4">
                                <em>Belum ada item. Silakan tambah produk di atas.</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="3" class="text-end fw-bold">GRAND TOTAL</td>
                        <td class="text-end fs-5 fw-bold text-success">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>
</body>
</html>
