@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Rincian Hasil Suara Masuk</h1>
    </div>
    <a href="{{ route('admin.hasil.cetak') }}" target="_blank" class="btn btn-success">
        <i class="fas fa-print mr-1"></i> Cetak Laporan (PDF)
    </a>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Log Data Pemilihan</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama Pemilih</th>
                            <th>Memilih Kandidat</th>
                            <th>Waktu Memilih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hasil as $vote)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            {{-- Pastikan relasi 'user' dan 'kandidat' ada di Model Vote --}}
                            <td>{{ $vote->user->name ?? 'User Dihapus' }}</td>
                            <td>{{ $vote->kandidat->nama_ketua ?? 'Kandidat Dihapus' }}</td>
                            <td>{{ $vote->created_at->format('d M Y, H:i:s') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada suara yang masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection