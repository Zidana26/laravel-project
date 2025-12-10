@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Manajemen Pemilih</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Seluruh Pemilih Terdaftar</h3>
            </div>
            <div class="card-body">
                {{-- 1. Tambahkan ID pada tabel ini --}}
                <table id="pemilihTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Prodi</th>
                            <th>Status Verifikasi</th>
                            <th>Status Memilih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pemilih as $user)
                        <tr>
                            {{-- 2. Isi semua kolom dengan data --}}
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
                                <span class="badge {{ $user->has_voted ? 'bg-primary' : 'bg-secondary' }}">
                                    {{ $user->has_voted ? 'Sudah Memilih' : 'Belum Memilih' }}
                                </span>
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
    </div>
</div>
@endsection

{{-- 3. Tambahkan script untuk mengaktifkan DataTables --}}
@push('scripts')
<script>
    $(document).ready(function() {
        $('#pemilihTable').DataTable({
            "responsive": true, 
            "lengthChange": false, 
            "autoWidth": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
            }
        });
    });
</script>
@endpush