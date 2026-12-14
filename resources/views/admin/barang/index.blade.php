<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - Rental Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Data Barang</h2>
            <p class="text-muted">Kelola data alat dan perlengkapan camping.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">
            + Tambah Barang
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="60">No</th>
                            <th width="120">Foto</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga / Hari</th>
                            <th>Stok</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($barang as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}"
                                             width="90"
                                             class="img-thumbnail"
                                             alt="Foto barang">
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>

                                <td>{{ $item->nama_barang }}</td>

                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>

                                <td>
                                    Rp {{ number_format($item->harga_sewa_per_hari, 0, ',', '.') }}
                                </td>

                                <td>{{ $item->stok_total }}</td>

                                <td>
                                    <a href="{{ route('admin.barang.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.barang.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada data barang.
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