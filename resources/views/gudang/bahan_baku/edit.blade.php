<!DOCTYPE html>
<html>
<head>
    <title>Edit Stok Bahan Baku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="card-title">Edit Stok: {{ $bahan->nama }}</h1>
                <p>Perbarui jumlah stok untuk bahan baku ini.</p>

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

                <form action="{{ route('gudang.bahan_baku.update', $bahan->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Memberitahu Laravel bahwa ini adalah request UPDATE --}}

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Stok</label>
                        {{-- Mengisi value dengan data lama jika validasi gagal, atau data dari database --}}
                        <input type="number" class="form-control" id="jumlah" name="jumlah" required value="{{ old('jumlah', $bahan->jumlah) }}" min="0">
                    </div>

                    <button type="submit" class="btn btn-primary">Update Stok</button>
                    <a href="{{ route('gudang.bahan_baku.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

