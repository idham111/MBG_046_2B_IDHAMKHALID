<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Permintaan Bahan Baku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
    <div class="container card p-4 shadow-sm">
        <h1 class="mb-3">Buat Permintaan Baru</h1>
        <p>Isi detail menu dan bahan baku yang Anda butuhkan untuk tanggal masak yang direncanakan.</p>

        {{-- Bagian untuk menampilkan pesan error dari validasi atau controller --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Oops! Terjadi kesalahan validasi:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        {{-- Akhir bagian error --}}

        <form action="{{ route('dapur.permintaan.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tgl_masak" class="form-label">Tanggal Masak</label>
                    <input type="date" class="form-control" id="tgl_masak" name="tgl_masak" required value="{{ old('tgl_masak') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jumlah_porsi" class="form-label">Jumlah Porsi</label>
                    <input type="number" class="form-control" id="jumlah_porsi" name="jumlah_porsi" required value="{{ old('jumlah_porsi') }}" min="1">
                </div>
            </div>
            <div class="mb-3">
                <label for="menu_makan" class="form-label">Menu yang Akan Dibuat</label>
                <input type="text" class="form-control" id="menu_makan" name="menu_makan" required value="{{ old('menu_makan') }}">
            </div>

            <hr>
            <h4>Bahan Baku yang Dibutuhkan</h4>
            <div id="bahan-list">
                {{-- Baris input bahan akan ditambahkan di sini oleh JavaScript --}}
            </div>
            
            <button type="button" id="add-bahan" class="btn btn-success mt-2">Tambah Bahan</button>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Ajukan Permintaan</button>
                <a href="{{ route('dapur.permintaan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const addBahanBtn = document.getElementById('add-bahan');
            const bahanList = document.getElementById('bahan-list');
            let bahanIndex = 0;

            
            function addBahanRow() {
                const newBahanRow = document.createElement('div');
                newBahanRow.classList.add('row', 'mb-2', 'align-items-center');
                
                newBahanRow.innerHTML = `
                    <div class="col-md-6">
                        <select name="bahans[${bahanIndex}][id]" class="form-select" required>
                            <option value="">-- Pilih Bahan Baku --</option>
                            @foreach ($bahanBakus as $bahan)
                                <option value="{{ $bahan->id }}">{{ $bahan->nama }} (Stok: {{ $bahan->jumlah }} {{ $bahan->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="bahans[${bahanIndex}][jumlah]" class="form-control" placeholder="Jumlah" required min="1">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-bahan">Hapus</button>
                    </div>
                `;
                bahanList.appendChild(newBahanRow);
                bahanIndex++; 
            }

            
            addBahanBtn.addEventListener('click', addBahanRow);

          
            bahanList.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('remove-bahan')) {
                   
                    e.target.closest('.row').remove();
                }
            });

            
            addBahanRow();
        });
    </script>
</body>
</html>

