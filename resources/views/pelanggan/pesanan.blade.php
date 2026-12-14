<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya - Rental Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('pelanggan.dashboard') }}">
            Rental Camping
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-5">

    <h2 class="fw-bold">Pesanan Saya</h2>
    <p class="text-muted">Daftar transaksi penyewaan dan pembayaran Anda.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @forelse($sewa as $item)

        @php
            $pembayaran = $item->pembayaran->sortByDesc('id')->first();
        @endphp

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <h5 class="fw-bold">Pesanan #{{ $item->id }}</h5>

                <p class="mb-1">
                    Tanggal Pesan: {{ $item->tgl_pesan }}
                </p>

                <p class="mb-1">
                    Tanggal Sewa:
                    {{ $item->tgl_mulai }} sampai {{ $item->tgl_selesai }}
                </p>

                <p class="fw-bold text-success">
                    Total: Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                </p>

                <hr>

                <h6>Barang yang Disewa:</h6>

                @foreach($item->detailSewa as $detail)
                    <p class="mb-1">
                        {{ $detail->barang->nama_barang }}
                        ({{ $detail->jumlah }} unit)
                    </p>
                @endforeach

                <hr>

                <p>
                    Status Penyewaan:
                    <span class="badge bg-secondary">
                        {{ $item->status }}
                    </span>
                </p>

                @if($pembayaran)
                    <p>
                        Status Pembayaran:
                        <span class="badge bg-info text-dark">
                            {{ $pembayaran->status_verifikasi }}
                        </span>
                    </p>
                @endif

                @if(
                    $item->status === 'menunggu_pembayaran' &&
                    (!$pembayaran || $pembayaran->status_verifikasi === 'ditolak')
                )

                    <div class="alert alert-warning">
                        Silakan lakukan transfer sesuai total biaya,
                        kemudian unggah bukti pembayaran.
                    </div>

                    <form action="{{ route('pelanggan.pembayaran.store', $item->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <label class="form-label fw-bold">
                            Upload Bukti Pembayaran
                        </label>

                        <input type="file"
                               name="bukti_bayar"
                               class="form-control mb-3"
                               accept="image/jpeg,image/png"
                               required>

                        <button type="submit" class="btn btn-success">
                            Kirim Bukti Pembayaran
                        </button>

                    </form>

                @elseif($pembayaran && $pembayaran->status_verifikasi === 'menunggu')

                    <div class="alert alert-info mb-0">
                        Bukti pembayaran sudah dikirim.
                        Silakan tunggu verifikasi admin.
                    </div>

                @elseif($pembayaran && $pembayaran->status_verifikasi === 'diterima')

                    <div class="alert alert-success mb-0">
                        Pembayaran sudah diterima oleh admin.
                    </div>

                @elseif($pembayaran && $pembayaran->status_verifikasi === 'ditolak')

                    <div class="alert alert-danger">
                        Pembayaran sebelumnya ditolak. Silakan unggah ulang bukti pembayaran.
                    </div>

                @endif

            </div>
        </div>

    @empty

        <div class="alert alert-info">
            Kamu belum memiliki pesanan penyewaan.
        </div>

    @endforelse

    <a href="{{ route('pelanggan.dashboard') }}"
       class="btn btn-outline-secondary">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>
