<!DOCTYPE html>
<html>
<head>
    <title>MyCleanDashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
            border-color: #0d6efd !important;
        }
        .dashboard-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
        }
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">MyCleanDashboard</a>
        </div>
    </nav>

    <div class="main-wrapper container">

        <div class="text-center mb-5 mt-5">
            <h1 class="display-4 fw-bold text-dark">Selamat Datang</h1>
            <p class="lead text-muted">Sistem Manajemen Inventaris & Order</p>
        </div>

        <div class="row justify-content-center g-4"> {{-- g-4 adds consistent gap --}}

            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0 h-100 hover-card text-center p-4">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <div class="dashboard-icon text-primary">📦</div>
                        <h3 class="card-title fw-bold">Orders</h3>
                        <p class="card-text text-muted mb-4">
                            Kelola pesanan masuk, status pengiriman, dan invoice.
                        </p>
                        <a href="{{ route('orders.index') }}" class="btn btn-primary w-100 mt-auto">Masuk ke Orders</a>
                    </div>
                </div>
            </div>

            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0 h-100 hover-card text-center p-4">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <div class="dashboard-icon text-success">🏷️</div>
                        <h3 class="card-title fw-bold">Products</h3>
                        <p class="card-text text-muted mb-4">
                            Update stok, ubah harga, dan tambah produk baru.
                        </p>
                        <a href="{{ route('produk.index') }}" class="btn btn-success w-100 mt-auto">Masuk ke Products</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
