<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Gudang - Daftar Bahan Baku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Daftar Bahan Baku</h1>
            <div>
                <a href="{{ route('gudang.bahan_baku.create') }}" class="btn btn-primary">Tambah Bahan Baku</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>

        {{-- Menampilkan pesan sukses setelah operasi (tambah/update/hapus) --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Menampilkan pesan error (misalnya saat gagal hapus) --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <table class="table table-bordered table-striped shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Tgl Kadaluarsa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahanBakus as $bahan)
                <tr>
                    <td>{{ $bahan->id }}</td>
                    <td>{{ $bahan->nama }}</td>
                    <td>{{ $bahan->kategori }}</td>
                    <td>{{ $bahan->jumlah }}</td>
                    <td>{{ $bahan->satuan }}</td>
                    <td>{{ \Carbon\Carbon::parse($bahan->tanggal_kadaluarsa)->format('d M Y') }}</td>
                    <td>
                        @php
                            $status = $bahan->status;
                            $badgeColor = 'secondary';
                            if ($status == 'Tersedia') $badgeColor = 'success';
                            if ($status == 'Segera Kadaluarsa') $badgeColor = 'warning';
                            if ($status == 'Kadaluarsa' || $status == 'Habis') $badgeColor = 'danger';
                        @endphp
                        <span class="badge bg-{{ $badgeColor }}">{{ $status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('gudang.bahan_baku.edit', $bahan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        
                        <form action="{{ route('gudang.bahan_baku.destroy', $bahan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus bahan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data bahan baku.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>

