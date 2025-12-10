@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dasbor Admin</h1>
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
            <div class="col-lg-4 col-md-6 col-12">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalPemilih }}</h3>
                        <p>Total Pemilih</p>
                    </div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <a href="{{ route('admin.pemilih.index') }}" class="small-box-footer">Info lebih lanjut <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $totalKandidat }}</h3>
                        <p>Jumlah Kandidat</p>
                    </div>
                    <div class="icon"><i class="fas fa-user-tie"></i></div>
                    <a href="{{ route('kandidat.index') }}" class="small-box-footer">Info lebih lanjut <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-12">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $totalSuara }}</h3>
                        <p>Total Suara Masuk</p>
                    </div>
                    <div class="icon"><i class="fas fa-vote-yea"></i></div>
                    <a href="{{ route('admin.hasil.index') }}" class="small-box-footer">Info lebih lanjut <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header border-0">
                        <h3 class="card-title">Grafik Perolehan Suara</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="hasilSuaraChart" style="height: 300px; max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Aktivitas Suara Terbaru</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="products-list product-list-in-card pl-2 pr-2">
                            @forelse($votes as $vote)
                            <li class="item">
                                <div class="product-img">
                                    <img src="{{ $vote->user && $vote->user->foto ? asset('storage/foto_profil/'.$vote->user->foto) : asset('adminlte/dist/img/default-150x150.png') }}" alt="Foto Pemilih" class="img-size-50">
                                </div>
                                <div class="product-info">
                                    <span class="product-title">{{ $vote->user->name ?? 'User Dihapus' }}</span>
                                    <span class="product-description">
                                        Memilih: {{ $vote->kandidat->nama_ketua ?? 'Kandidat Dihapus' }}
                                        <span class="float-right">{{ $vote->created_at->diffForHumans() }}</span>
                                    </span>
                                </div>
                            </li>
                            @empty
                            <li class="item text-center">Belum ada aktivitas.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Script untuk Grafik diletakkan di sini menggunakan @push --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('hasilSuaraChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'doughnut', 
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Jumlah Suara',
                    data: {!! json_encode($chartData) !!},
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(255, 206, 86, 0.8)',
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Distribusi Suara Kandidat'
                    }
                }
            }
        });
    });
</script>
@endpush