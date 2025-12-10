@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Tambah Kandidat Baru</h1>
    </div>
</div>
<div class="content">
    <div class="container-fluid">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Formulir Pendaftaran Kandidat</h3>
            </div>
            
            {{-- 1. Tambahkan action ke route dan enctype untuk upload file --}}
            <form action="{{ route('admin.kandidat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="nama_ketua">Nama Ketua</label>
                        <input type="text" name="nama_ketua" class="form-control" id="nama_ketua" placeholder="Masukkan Nama Ketua" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_wakil">Nama Wakil Ketua</label>
                        <input type="text" name="nama_wakil" class="form-control" id="nama_wakil" placeholder="Masukkan Nama Wakil" required>
                    </div>
                    <div class="form-group">
                        <label for="nomor_urut">Nomor Urut</label>
                        <input type="number" name="nomor_urut" class="form-control" id="nomor_urut" placeholder="Masukkan Nomor Urut" required>
                    </div>
                    <div class="form-group">
                        <label for="visi_misi">Visi & Misi</label>
                        <textarea name="visi_misi" class="form-control" id="visi_misi" rows="4" placeholder="Masukkan Visi & Misi" required></textarea>
                    </div>
                    
                    {{-- 2. Tambahkan input untuk upload foto --}}
                    <div class="form-group">
                        <label for="foto">Foto Pasangan Kandidat</label>
                        <input type="file" name="foto" class="form-control-file" id="foto" required>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection