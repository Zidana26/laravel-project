@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid"><h1 class="m-0">Manajemen Panitia</h1></div>
</div>
<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Data Anggota Panitia</h3></div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($panitiaList as $panitia)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $panitia->name }}</td>
                            <td>{{ $panitia->nim }}</td>
                            <td>{{ $panitia->email }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">Belum ada panitia yang terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection