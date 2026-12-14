<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Camping - Rental Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .product-card {
            transition: 0.3s;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            height: 210px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="{{ route('pelanggan.dashboard') }}"
       class="navbar-brand fw-bold">
        Rental Camping
    </a>

    <div class="d-flex align-items-center gap-3">
        <span class="text-white">
            Halo, {{ session('pelanggan_nama') }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Katalog Alat Camping</h2>
        <p class="text-muted">
            Temukan perlengkapan camping terbaik untuk petualanganmu.
        </p>
    </div>

    <div class="row g-4">

        @forelse($barang as $item)

            <div class="col-md-4 col-lg-3">

                <div class="card product-card border-0 shadow-sm">

                    @if($item->foto)
                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            class="card-img-top product-image"
                            alt="{{ $item->nama_barang }}"
                        >
                    @else
                        <div class="bg-secondary text-white d-flex justify-content-center align-items-center product-image">
                            Tidak Ada Foto
                        </div>
                    @endif

                    <div class="card-body">

                        <span class="badge bg-primary mb-2">
                            {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                        </span>

                        <h5 class="fw-bold">
                            {{ $item->nama_barang }}
                        </h5>

                        <p class="text-muted small">
                            {{ Str::limit($item->deskripsi, 80) }}
                        </p>

                        <h6 class="text-success fw-bold">
                            Rp {{ number_format($item->harga_sewa_per_hari, 0, ',', '.') }}
                            / hari
                        </h6>

                        <p class="small text-muted">
                            Stok: {{ $item->stok_total }} unit
                        </p>

                        <a href="{{ route('pelanggan.detail', $item->id) }}"
                           class="btn btn-primary w-100">
                            Lihat Detail
                        </a>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada barang tersedia.
                </div>
            </div>

        @endforelse

    </div>

</div>

</body>
</html>
