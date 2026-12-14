<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penyewaan | Rental Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Laporan Penyewaan</h2>
            <p class="text-muted mb-0">Ringkasan transaksi dan pendapatan rental camping.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            Kembali ke Dashboard
        </a>
    </div>

    {{-- Filter Tanggal --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Filter Laporan</h5>

            <form action="{{ route('admin.laporan.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai"
                            class="form-control"
                            value="{{ $tanggalMulai }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai"
                            class="form-control"
                            value="{{ $tanggalSelesai }}">
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">
                            Tampilkan
                        </button>
                        <a href="{{ route('admin.laporan.index') }}"
                            class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

        {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h3 class="fw-bold">{{ $totalTransaksi }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pendapatan Penyewaan</p>
                    <h3 class="fw-bold text-success">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Denda</p>
                    <h3 class="fw-bold text-danger">
                        Rp {{ number_format($totalDenda, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pendapatan Keseluruhan</p>
                    <h3 class="fw-bold text-success">
                        Rp {{ number_format($totalPendapatanKeseluruhan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Menunggu Pembayaran</p>
                    <h3 class="fw-bold text-warning">{{ $totalMenunggu }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Sedang Disewa / Sudah Dibayar</p>
                    <h3 class="fw-bold text-primary">{{ $totalDibayar }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">Sudah Dikembalikan</p>
                    <h3 class="fw-bold text-success">{{ $totalDikembalikan }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Laporan --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Riwayat Transaksi Penyewaan</h5>

                <button onclick="window.print()" class="btn btn-success">
                    Cetak Laporan
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>ID Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Pesan</th>
                            <th>Periode Sewa</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($sewa as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>#{{ $item->id }}</td>
                                <td>{{ $item->pelanggan->nama ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tgl_pesan)->format('d-m-Y') }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->tgl_mulai)->format('d-m-Y') }}
                                    sampai
                                    {{ \Carbon\Carbon::parse($item->tgl_selesai)->format('d-m-Y') }}
                                </td>
                                <td>
                                    Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if ($item->status === 'menunggu_pembayaran')
                                        <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                                    @elseif ($item->status === 'dibayar')
                                        <span class="badge bg-primary">Dibayar</span>
                                    @elseif ($item->status === 'dikembalikan')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    Rp {{ number_format($item->pengembalian->denda ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data transaksi penyewaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <p class="text-muted small mb-0">
                Laporan dibuat oleh sistem Rental Camping.
            </p>

        </div>
    </div>

</div>

<style>
@media print {
    body {
        background: white !important;
    }

    .btn, form, a {
        display: none !important;
    }

    .container {
        max-width: 100% !important;
    }

    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
}
</style>

</body>
</html>
