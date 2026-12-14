<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Rental Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="mb-4">
        <h2>Edit Barang</h2>
        <p class="text-muted">Ubah informasi alat camping.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.barang.update', $barang->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text"
                           name="nama_barang"
                           class="form-control"
                           value="{{ old('nama_barang', $barang->nama_barang) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('id_kategori', $barang->id_kategori) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Barang</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Sewa per Hari (Rp)</label>
                    <input type="number"
                           name="harga_sewa_per_hari"
                           class="form-control"
                           value="{{ old('harga_sewa_per_hari', $barang->harga_sewa_per_hari) }}"
                           min="0"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok Barang</label>
                    <input type="number"
                           name="stok_total"
                           class="form-control"
                           value="{{ old('stok_total', $barang->stok_total) }}"
                           min="0"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Barang Saat Ini</label>
                    <br>

                    @if($barang->foto)
                        <img src="{{ asset('storage/' . $barang->foto) }}"
                             width="150"
                             class="img-thumbnail mb-2"
                             alt="Foto barang">
                    @else
                        <p class="text-muted">Belum ada foto.</p>
                    @endif

                    <input type="file"
                           name="foto"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Barang
                </button>

                <a href="{{ route('admin.barang.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
