<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Daftar Pelanggan</h2>

        @if($pelanggan->isEmpty())
            <div class="alert alert-warning">Belum ada data pelanggan.</div>
        @else
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pelanggan as $plg)
                    <tr>
                        <td>{{ $plg->id }}</td>
                        <td>{{ $plg->nama }}</td>
                        <td>{{ $plg->email }}</td>
                        <td>{{ $plg->no_telepon }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>