@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h2 class="m-0">Dasbor Panitia - Verifikasi Pemilih</h2>
    </div>
</div>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                {{-- Notifikasi akan muncul jika ada pemilih yang belum divalidasi --}}
                @if($pemilihPending > 0)
                <div class="info-box bg-warning">
                    <span class="info-box-icon"><i class="fas fa-user-clock"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Pemberitahuan</span>
                        <span class="info-box-number">Ada {{ $pemilihPending }} pemilih baru yang menunggu validasi.</span>
                        <div class="progress">
                            <div class="progress-bar" style="width: 100%"></div>
                        </div>
                        <span class="progress-description">
                            Silakan segera lakukan verifikasi pada tabel di bawah.
                        </span>
                    </div>
                </div>
                @endif
            </div>
        </div>
        {{-- Tabel Data Pemilih Terdaftar --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Pemilih Terdaftar</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Prodi</th>
                            <th>Status</th>
                            <th style="width: 150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pemilih as $user)
                        <tr class="{{ $user->validasi != 'Tervalidasi' ? 'table-warning' : '' }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->nim }}</td>
                            <td>{{ $user->prodi }}</td>
                            <td>
                                <span class="badge {{ $user->validasi == 'Tervalidasi' ? 'bg-success' : 'bg-warning' }}">
                                    {{ $user->validasi ?? 'Belum Divalidasi' }}
                                </span>
                            </td>
                            <td>
                                @if($user->validasi != 'Tervalidasi')
                                    <form action="{{ route('panitia.validasi', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Validasi</button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-sm" disabled>Tervalidasi</button>
                                @endif
                                
                                <form action="{{ route('panitia.hapus', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pemilih yang mendaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Daftar Kandidat --}}
        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">Daftar Kandidat Terdaftar</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($kandidat as $calon)
                        <div class="col-md-4">
                            <div class="card card-primary card-outline">
                                <div class="card-body box-profile">
                                    <div class="text-center">
                                        <img class="profile-user-img img-fluid img-circle" src="{{ asset('storage/foto_kandidat/' . $calon->foto) }}" alt="Foto Kandidat">
                                    </div>
                                    <h3 class="profile-username text-center">{{ $calon->nama_ketua }} & {{ $calon->nama_wakil }}</h3>
                                    <p class="text-muted text-center">Nomor Urut {{ $calon->nomor_urut }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="col-12 text-center">Belum ada kandidat yang terdaftar.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection