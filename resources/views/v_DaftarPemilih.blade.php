<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemilih</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        table img {
            max-width: 70px;
            height: auto;
            display: block; /* Memastikan gambar tidak ada spasi di bawah */
            margin: 0 auto; /* Tengah gambar */
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
            <a class="navbar-brand" href="#">Amikom Purwokerto Home</a>
            <div class="collapse navbar-collapse justify-content-end">
                <form class="form-inline my-2 my-lg-0">
                    <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
                </form>
            </div>
        </nav>

        <h1 class="mb-3">DATA PEMILIH</h1>
        <p class="lead">List of users</p>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Prodi</th>
                        <th>Foto</th>
                        <th>Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    @foreach ($data as $row)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $row->nama }}</td> <!-- Ini yang diperbaiki -->
                            <td>{{ $row->nim }}</td>
                            <td>{{ $row->prodi }}</td>
                            <td class="text-center">
                            @if ($row->foto && file_exists(public_path('img/foto/' . $row->foto)))
                                <img src="{{ asset('img/foto/' . $row->foto) }}" alt="Foto {{ $row->nama }}">
                            @else
                            <span class="text-muted">Tidak ada foto</span>
                            @endif
                         </td>
                        <td>
                                @if ($row->validasi == 'Tervalidasi')
                                <button class="btn btn-secondary btn-sm" disabled>Tervalidasi</button>
                                @else
                                <form action="" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success btn-sm">Validasi</button>
                                </form>
                                <form action="" method="POST" class="d-inline ml-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                             </form>
                            @endif
                        </td>
                    </tr>

                    @endforeach
                    @if ($data->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data pemilih.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>