<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4 text-center">Data Mahasiswa (Raw SQL)</h2>

    <a href="/mahasiswa/create" class="btn btn-primary mb-3">+ Tambah Data</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jurusan</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($data as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->nim }}</td>
                <td>{{ $d->jurusan }}</td>
                <td>
                    <a href="/mahasiswa/edit/{{ $d->id }}" class="btn btn-warning btn-sm">Edit</a>

                    <a href="/mahasiswa/delete/{{ $d->id }}" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin mau hapus?')">
                       Hapus
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

</body>
</html>