@extends('layouts.admin')

@section('content')
    {{-- Judul Halaman --}}
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Profile</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- Konten Utama --}}
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                {{-- Kolom untuk Informasi Profil --}}
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            {{-- Menggunakan partial view bawaan Breeze untuk form info profil --}}
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                {{-- Kolom untuk Update Password --}}
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            {{-- Menggunakan partial view bawaan Breeze untuk form update password --}}
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                 {{-- Kolom untuk Hapus Akun --}}
                <div class="col-lg-12">
                     <div class="card">
                        <div class="card-body">
                            {{-- Menggunakan partial view bawaan Breeze untuk hapus akun --}}
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection