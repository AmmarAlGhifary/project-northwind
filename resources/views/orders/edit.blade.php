<!DOCTYPE html>
<html>
<head>
    <title>Edit Order #{{ $order->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2>Edit Order #{{ $order->id }}</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm mb-3">Kembali</a>

        <form action="{{ route('orders.update', $order->id) }}" method="POST" class="card p-4 shadow-sm">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-select">
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ $order->customer_id == $c->id ? 'selected' : '' }}>
                            {{ $c->company ?? $c->first_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Employee</label>
                <select name="employee_id" class="form-select">
                    @foreach($employees as $e)
                        <option value="{{ $e->id }}" {{ $order->employee_id == $e->id ? 'selected' : '' }}>
                            {{ $e->first_name }} {{ $e->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Order</label>
                <input type="date" name="order_date" class="form-control"
                       value="{{ date('Y-m-d', strtotime($order->order_date)) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Shipper</label>
                <select name="shipper_id" class="form-select">
                    @foreach($shippers as $s)
                        <option value="{{ $s->id }}" {{ $order->shipper_id == $s->id ? 'selected' : '' }}>
                            {{ $s->company ?? $s->first_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Status Order</label>
                <select name="status_id" class="form-select bg-warning-subtle">
                    @foreach($statuses as $st)
                        <option value="{{ $st->id }}" {{ $order->status_id == $st->id ? 'selected' : '' }}>
                            {{ $st->status_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Order</button>
        </form>
    </div>
</body>
</html>
