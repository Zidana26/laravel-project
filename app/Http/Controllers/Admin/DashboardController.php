<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kandidat;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
{
    // ... (kode untuk menghitung total pemilih, kandidat, dan suara) ...
    $totalPemilih = \App\Models\User::where('role', 'user')->count();
    $totalKandidat = \App\Models\Kandidat::count();
    $totalSuara = \App\Models\Vote::count();
    $votes = \App\Models\Vote::with('user', 'kandidat')->latest()->take(5)->get();

    // --- Pastikan bagian untuk memformat data grafik ini sudah ada ---
    $hasilSuara = \App\Models\Vote::select('kandidat_id', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                       ->groupBy('kandidat_id')
                       ->with('kandidat')
                       ->get();
    
    $chartLabels = $hasilSuara->map(function ($item) {
        return $item->kandidat->nama_ketua ?? 'N/A';
    });

    $chartData = $hasilSuara->map(function ($item) {
        return $item->total;
    });

    // --- Kirim semua data ke View ---
    return view('admin.dashboard', [
        'totalPemilih' => $totalPemilih,
        'totalKandidat' => $totalKandidat,
        'totalSuara' => $totalSuara,
        'votes' => $votes,
        'chartLabels' => $chartLabels,
        'chartData' => $chartData,
    ]);
    }
}