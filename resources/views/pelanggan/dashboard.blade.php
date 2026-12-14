
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Rental Camping</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/pelanggan/dashboard">
            Rental Camping
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-light text-success">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="fw-bold">
                Selamat Datang, {{ session('pelanggan_nama') }}!
            </h2>

            <p class="text-muted">
                Selamat datang di dashboard pelanggan Rental Camping.
                Silakan jelajahi layanan penyewaan perlengkapan camping kami.
            </p>

            <hr>

            <h5 class="fw-bold">Menu Pelanggan</h5>

            <div class="row mt-3">
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5>🏕️ Katalog Barang</h5>
                            <p class="text-muted">
                                Lihat perlengkapan camping yang tersedia.
                            </p>
                            <span class="badge bg-secondary">
                                <a href="{{ route('pelanggan.katalog') }}"
                                class="btn btn-primary mt-2">Jelajahi Katalog</a>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5>📋 Pesanan Saya</h5>
                            <p class="text-muted">
                                Lihat riwayat dan status penyewaan.
                            </p>
                            <span class="badge bg-secondary">
                                <a href="{{ route('pelanggan.pesanan') }}" class="btn btn-success mt-2">
                                    Lihat Pesanan Saya
                                </a>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5>👤 Profil Saya</h5>
                            <p class="text-muted">
                                Informasi akun pelanggan.
                            </p>
                            <a href="{{ route('pelanggan.profil') }}"class="btn btn-warning mt-2">
                            Lihat Profil Saya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
