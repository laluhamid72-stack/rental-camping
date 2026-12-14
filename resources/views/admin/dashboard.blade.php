<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rental Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">Rental Camping | Admin</span>

    <div class="d-flex align-items-center gap-3">
        <span class="text-white">
            Halo, {{ session('admin_nama') }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-4">

    <h3 class="fw-bold mb-1">Dashboard Admin</h3>
    <p class="text-muted">Selamat datang di halaman pengelolaan Rental Camping.</p>

    <div class="row g-3 mt-3">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pelanggan</p>
                    <h2 class="fw-bold">{{ $totalPelanggan }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Kategori</p>
                    <h2 class="fw-bold">{{ $totalKategori }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Barang</p>
                    <h2 class="fw-bold">{{ $totalBarang }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Penyewaan</p>
                    <h2 class="fw-bold">{{ $totalPenyewaan }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h5 class="fw-bold">Menu Pengelolaan</h5>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('admin.kategori.index') }}"
                    class="btn btn-primary">Kelola Kategori</a>
                    <a href="{{ route('admin.barang.index') }}"
                    class="btn btn-success">Kelola Barang</a>
                    <a href="{{ route('admin.sewa.index') }}"
                    class="btn btn-warning">Data Penyewaan</a>
                    <a href="{{ route('admin.pembayaran.index') }}"
                    class="btn btn-info">Data Pembayaran</a>
                    <a href="{{ route('admin.pengembalian.index') }}"
                    class="btn btn-dark">Pengembalian Barang</a>
                    <a href="{{ route('admin.laporan.index') }}"
                    class="btn btn-secondary">📊 Laporan Penyewaan</a>
                </div>

        </div>
    </div>

</div>

</body>
</html>
