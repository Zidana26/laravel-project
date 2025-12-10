@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Manajemen Daftar Kandidat</h1>
            </div>
            <div class="col-sm-7">
                <a href="{{ route('admin.kandidat.create') }}" class="btn btn-primary float-sm-right">
                    <i class="fas fa-plus-circle mr-1"></i> Tambah Kandidat Baru
                </a>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            @forelse($kandidatList as $kandidat)
                <div class="col-md-4">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle" src="{{ asset('storage/foto_kandidat/' . $kandidat->foto) }}" alt="Foto Pasangan Calon">
                            </div>
                            <h3 class="profile-username text-center">{{ $kandidat->nama_ketua }} &amp; {{ $kandidat->nama_wakil }}</h3>
                            <p class="text-muted text-center">Nomor Urut {{ $kandidat->nomor_urut }}</p>
                            <hr>
                            <strong><i class="fas fa-book mr-1"></i> Visi & Misi</strong>
                            <p class="text-muted">{{ $kandidat->visi_misi }}</p>

                            <div class="mt-3 text-center">
                                <form action="{{ route('admin.kandidat.destroy', $kandidat->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus kandidat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus Kandidat</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada kandidat yang terdaftar. Silakan tambahkan kandidat baru.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection