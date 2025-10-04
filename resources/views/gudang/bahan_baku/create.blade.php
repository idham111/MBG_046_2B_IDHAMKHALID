<!DOCTYPE html>
<html>
<head>
    <title>Tambah Bahan Baku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1>Tambah Bahan Baku Baru</h1>
        <p>Silakan isi form di bawah ini untuk menambahkan bahan baku baru.</p>

        {{-- Menampilkan error validasi jika ada --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('gudang.bahan_baku.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Bahan</label>
                <input type="text" class="form-control" id="nama" name="nama" required value="{{ old('nama') }}">
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" class="form-control" id="kategori" name="kategori" required value="{{ old('kategori') }}">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" id="jumlah" name="jumlah" required value="{{ old('jumlah') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="satuan" class="form-label">Satuan (kg, liter, ikat, dll)</label>
                    <input type="text" class="form-control" id="satuan" name="satuan" required value="{{ old('satuan') }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                    <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" required value="{{ old('tanggal_masuk') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa</label>
                    <input type="date" class="form-control" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" required value="{{ old('tanggal_kadaluarsa') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('gudang.bahan_baku.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>