<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Barang - Rental Camping</title>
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

    <div class="mb-4">
        <h3 class="fw-bold">Pengembalian Barang</h3>
        <p class="text-muted">Catat pengembalian barang dan perhitungan denda pelanggan.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Form Pengembalian</h5>

            <form action="{{ route('admin.pengembalian.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Penyewaan</label>
                    <select name="id_sewa" class="form-select" required>
                        <option value="">-- Pilih Penyewaan --</option>

                        @foreach($sewa as $item)
                            @if(!$item->pengembalian)
                                <option value="{{ $item->id }}"
                                    {{ old('id_sewa') == $item->id ? 'selected' : '' }}>
                                    #{{ $item->id }} -
                                    {{ $item->pelanggan->nama ?? 'Pelanggan' }}
                                    ({{ $item->tgl_mulai }} s/d {{ $item->tgl_selesai }})
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pengembalian</label>
                    <input type="date"
                           name="tgl_kembali"
                           class="form-control"
                           value="{{ old('tgl_kembali') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi Barang</label>
                    <select name="kondisi_barang" class="form-select" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="baik">Baik</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Pengembalian
                </button>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Riwayat Pengembalian</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Kembali</th>
                            <th>Kondisi Barang</th>
                            <th>Terlambat</th>
                            <th>Denda</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengembalian as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->sewa->pelanggan->nama ?? '-' }}</td>
                                <td>{{ $item->tgl_kembali }}</td>
                                <td>{{ ucfirst($item->kondisi_barang) }}</td>
                                <td>{{ $item->hari_terlambat }} hari</td>
                                <td>
                                    Rp {{ number_format($item->denda, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada riwayat pengembalian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">
        Kembali ke Dashboard
    </a>

</div>
</body>
</html>
