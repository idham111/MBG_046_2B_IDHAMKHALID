<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Permintaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
    <div class="container card p-4 shadow-sm">
        <h1 class="mb-3">Detail Permintaan #{{ $permintaan->id }}</h1>
        
        <div class="row">
            <div class="col-md-6">
                <p><strong>Pemohon:</strong> {{ $permintaan->pemohon->name }}</p>
                <p><strong>Tanggal Diajukan:</strong> {{ \Carbon\Carbon::parse($permintaan->created_at)->format('d M Y H:i') }}</p>
                <p><strong>Tanggal Masak:</strong> {{ \Carbon\Carbon::parse($permintaan->tgl_masak)->format('d M Y') }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Menu:</strong> {{ $permintaan->menu_makan }}</p>
                <p><strong>Jumlah Porsi:</strong> {{ $permintaan->jumlah_porsi }}</p>
                <p><strong>Status:</strong>
                    @php
                        $status = $permintaan->status;
                        $badgeColor = 'secondary';
                        if ($status == 'disetujui') $badgeColor = 'success';
                        if ($status == 'menunggu') $badgeColor = 'warning';
                        if ($status == 'ditolak') $badgeColor = 'danger';
                    @endphp
                    <span class="badge bg-{{ $badgeColor }} text-capitalize">{{ $status }}</span>
                </p>
            </div>
        </div>

        <hr>

        <h4>Daftar Bahan Baku yang Diminta</h4>
        <table class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>No.</th>
                    <th>Nama Bahan</th>
                    <th>Jumlah Diminta</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($permintaan->details as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail->bahanBaku->nama }}</td>
                    <td>{{ $detail->jumlah_diminta }} {{ $detail->bahanBaku->satuan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            <a href="{{ route('dapur.permintaan.index') }}" class="btn btn-primary">Kembali ke Daftar</a>
        </div>
    </div>
</body>
</html>

