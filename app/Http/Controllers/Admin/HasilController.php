<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vote;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // <--- PASTIKAN BARIS INI ADA

class HasilController extends Controller
{
    public function index()
    {
        $hasilSuara = Vote::with('user', 'kandidat')->latest()->get();
        return view('admin.hasil.index', ['hasil' => $hasilSuara]);
    }

    // --- FUNGSI UNTUK CETAK PDF ---
    public function cetakPdf()
    {
        // Ambil data agregat untuk laporan
        $hasil = \App\Models\Vote::select('kandidat_id', DB::raw('count(*) as total_suara'))
                               ->groupBy('kandidat_id')
                               ->orderBy('total_suara', 'desc')
                               ->with('kandidat')
                               ->get();

        // Muat view khusus untuk PDF dan kirim datanya
        $pdf = PDF::loadView('admin.hasil.cetak', ['hasil' => $hasil]);

        // Tampilkan PDF di browser
        return $pdf->stream('laporan-hasil-pemilihan.pdf');
    }
}