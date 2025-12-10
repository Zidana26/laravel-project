<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hasil Pemilihan</title>
    <style>
        body { font-family: sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; } .header p { margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN HASIL AKHIR PEMILIHAN</h1>
        <p>KETUA DAN WAKIL KETUA BEM UNIVERSITAS AMIKOM PURWOKERTO</p>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Peringkat</th>
                <th>Nama Kandidat</th>
                <th style="width: 30%;">Total Suara</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hasil as $data)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>{{ $data->kandidat->nama_ketua ?? 'N/A' }} &amp; {{ $data->kandidat->nama_wakil ?? '' }}</td>
                <td style="text-align: center;"><strong>{{ $data->total_suara }} Suara</strong></td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align: center;">Belum ada suara.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>