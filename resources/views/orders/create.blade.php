<!DOCTYPE html>
<html>
<head>
    <title>Tambah Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2>Tambah Order Baru</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm mb-3">Kembali</a>

        @error('duplicate')
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Gagal!</strong> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @enderror

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST" class="card p-4 shadow-sm">
            @csrf

            <div class="mb-3">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">Pilih Customer</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->company ?? '' }} {{ $c->first_name ?? '' }} {{ $c->last_name ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Employee</label>
                <select name="employee_id" class="form-select" required>
                    <option value="">Pilih Employee</option>
                    @foreach($employees as $e)
                        <option value="{{ $e->id }}" {{ old('employee_id') == $e->id ? 'selected' : '' }}>
                            {{ $e->first_name ?? '' }} {{ $e->last_name ?? '' }} {{ $e->company ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Order</label>
                <input type="date" name="order_date" class="form-control"
                       max="{{ date('Y-m-d') }}"
                       value="{{ old('order_date') }}" required>
                <small class="text-muted">Tidak boleh memilih tanggal masa depan.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Shipper</label>
                <select name="shipper_id" class="form-select" required>
                    <option value="">Pilih Shipper</option>
                    @foreach($shippers as $s)
                        <option value="{{ $s->id }}" {{ old('shipper_id') == $s->id ? 'selected' : '' }}>
                            {{-- Show Company OR Name --}}
                            {{ $s->company ?? '' }} {{ $s->shipper_name ?? '' }} {{ $s->first_name ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
