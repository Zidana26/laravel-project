@extends('layouts.admin')
@section('content')
    <div class="content-header">
        <div class="container-fluid"><h1 class="m-0">Pengaturan Jadwal Pemilihan</h1></div>
    </div>
    <div class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Atur Periode Voting</h3></div>
                <form action="{{ route('admin.pengaturan.update') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="mulai_voting">Waktu Mulai Voting</label>
                            <input type="datetime-local" name="mulai_voting" class="form-control" value="{{ $mulai->value ?? '' }}" required>
                        </div>
                        <div class="form-group">
                            <label for="selesai_voting">Waktu Selesai Voting</label>
                            <input type="datetime-local" name="selesai_voting" class="form-control" value="{{ $selesai->value ?? '' }}" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection