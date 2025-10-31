<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Daftar Pesanan</h2>
        @if($pesanan->isEmpty())
            <div class="alert alert-warning">Belum ada data pesanan.</div>
        @else
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanan as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->tanggal_pesanan }}</td>
                        <td>{{ $item->pelanggan->nama }}</td> {{-- Mengakses relasi pelanggan --}}
                        <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $item->status == 'selesai' ? 'success' : 'warning' }}">{{ $item->status }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>