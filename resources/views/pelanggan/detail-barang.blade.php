<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang - Rental Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('pelanggan.dashboard') }}">
            Rental Camping
        </a>
        <a href="{{ route('pelanggan.katalog') }}" class="btn btn-light btn-sm">
            Kembali ke Katalog
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="row g-0">
            <div class="col-md-5">
                @if($barang->foto)
                    <img src="{{ asset('storage/'.$barang->foto) }}"
                         class="img-fluid rounded-start w-100"
                         style="height: 350px; object-fit: cover;"
                         alt="{{ $barang->nama_barang }}">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-secondary text-white"
                         style="height: 350px;">
                        Foto belum tersedia
                    </div>
                @endif
            </div>

            <div class="col-md-7">
                <div class="card-body p-4">
                    <span class="badge bg-success mb-2">
                        {{ $barang->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                    </span>

                    <h2 class="fw-bold">{{ $barang->nama_barang }}</h2>

                    <h4 class="text-success mt-3">
                        Rp{{ number_format($barang->harga_sewa_per_hari, 0, ',', '.') }}
                        <small class="text-muted fs-6">/ hari</small>
                    </h4>

                    <hr>

                    <h5>Deskripsi Barang</h5>
                    <p>{{ $barang->deskripsi ?: 'Belum ada deskripsi barang.' }}</p>

                    <p>
                        <strong>Stok tersedia:</strong>
                        {{ $barang->stok_total }} unit
                    </p>

                    <div class="d-flex gap-2 mt-4">

                        <a href="{{ route('pelanggan.katalog') }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>

                        <a href="{{ route('pelanggan.sewa.create', $barang->id) }}" class="btn btn-success">
                            Sewa Sekarang
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
