<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran - Rental Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold">
        Rental Camping | Admin
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-danger btn-sm">Logout</button>
    </form>
</nav>

<div class="container py-4">

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Pembayaran</h3>
            <p class="text-muted mb-0">Daftar pembayaran dari pelanggan.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah Bayar</th>
                            <th>Bukti Transfer</th>
                            <th>Status Verifikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pembayaran as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->sewa->pelanggan->nama ?? '-' }}
                                </td>

                                <td>{{ $item->tgl_bayar }}</td>

                                <td>
                                    Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($item->bukti_bayar)
                                        <a href="{{ asset('storage/' . $item->bukti_bayar) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-primary">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-muted">Belum ada bukti</span>
                                    @endif
                                </td>

                                <td>
    @if($item->status_verifikasi == 'diterima')
        <span class="badge bg-success">Diterima</span>
    @elseif($item->status_verifikasi == 'ditolak')
        <span class="badge bg-danger">Ditolak</span>
    @else
        <span class="badge bg-warning text-dark">Menunggu</span>
    @endif
</td>

<td>
    @if($item->status_verifikasi != 'diterima')
        <form action="{{ route('admin.pembayaran.verifikasi', $item->id) }}"
              method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status_verifikasi" value="diterima">
            <button type="submit" class="btn btn-success btn-sm"
                    onclick="return confirm('Terima pembayaran ini?')">
                Terima
            </button>
        </form>
    @endif

    @if($item->status_verifikasi != 'ditolak')
        <form action="{{ route('admin.pembayaran.verifikasi', $item->id) }}"
              method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="status_verifikasi" value="ditolak">
            <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Tolak pembayaran ini?')">
                Tolak
            </button>
        </form>
    @endif
</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
