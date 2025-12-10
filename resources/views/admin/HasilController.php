<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vote;
use Illuminate\Support\Facades\DB;

class HasilController extends Controller
{
    public function index()
    {
        // Query untuk menghitung total suara per kandidat
        $hasilSuara = Vote::select('kandidat_id', DB::raw('count(*) as total_suara'))
                          ->groupBy('kandidat_id')
                          ->orderBy('total_suara', 'desc') // Urutkan dari suara terbanyak
                          ->with('kandidat') // Ambil info kandidat
                          ->get();

        return view('admin.hasil.index', ['hasil' => $hasilSuara]);
    }
}