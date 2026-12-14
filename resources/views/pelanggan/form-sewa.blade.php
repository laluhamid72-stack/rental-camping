<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penyewaan - Rental Camping</title>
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
    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-body p-4">
            <h3 class="fw-bold mb-4">Form Penyewaan Barang</h3>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" class="form-control"
                       value="{{ $barang->nama_barang }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Sewa per Hari</label>
                <input type="text" class="form-control"
                       value="Rp{{ number_format($barang->harga_sewa_per_hari, 0, ',', '.') }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok Tersedia</label>
                <input type="text" class="form-control"
                       value="{{ $barang->stok_total }} unit" readonly>
            </div>

            <form action="{{ route('pelanggan.sewa.store', $barang->id) }}"
                  method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tanggal Mulai Sewa</label>
                    <input type="date" name="tgl_mulai"
                           class="form-control" min="{{ date('Y-m-d') }}"
                           value="{{ old('tgl_mulai') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Selesai Sewa</label>
                    <input type="date" name="tgl_selesai"
                           class="form-control" min="{{ date('Y-m-d') }}"
                           value="{{ old('tgl_selesai') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Jumlah Barang</label>
                    <input type="number" name="jumlah"
                           class="form-control"
                           min="1" max="{{ $barang->stok_total }}"
                           value="{{ old('jumlah', 1) }}" required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Ajukan Penyewaan
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
