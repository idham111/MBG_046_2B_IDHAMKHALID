<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Dapur - Daftar Permintaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Daftar Permintaan Bahan Baku Anda</h1>
            <div>
                <a href="{{ route('dapur.permintaan.create') }}" class="btn btn-primary">Buat Permintaan Baru</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>

        <table class="table table-bordered table-striped shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Menu Makan</th>
                    <th>Tanggal Masak</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($permintaans as $permintaan)
                <tr>
                    <td>{{ $permintaan->id }}</td>
                    <td>{{ $permintaan->menu_makan }}</td>
                    <td>{{ \Carbon\Carbon::parse($permintaan->tgl_masak)->format('d M Y') }}</td>
                    <td>
                        @php
                            $status = $permintaan->status;
                            $badgeColor = 'secondary';
                            if ($status == 'disetujui') $badgeColor = 'success';
                            if ($status == 'menunggu') $badgeColor = 'warning';
                            if ($status == 'ditolak') $badgeColor = 'danger';
                        @endphp
                        <span class="badge bg-{{ $badgeColor }} text-capitalize">{{ $status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('dapur.permintaan.show', $permintaan->id) }}" class="btn btn-info btn-sm">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Anda belum pernah membuat permintaan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
