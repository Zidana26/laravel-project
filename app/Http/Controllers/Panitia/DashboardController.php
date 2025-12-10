<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kandidat;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua pemilih
        $pemilih = \App\Models\User::where('role', 'user')->get();
    
        // Ambil data kandidat
        $kandidat = \App\Models\Kandidat::all();
    
        // HITUNG JUMLAH PEMILIH YANG BELUM DIVALIDASI
        $pemilihPending = $pemilih->where('validasi', '!=', 'Tervalidasi')->count();
    
        // Kirim semua data, termasuk jumlah pemilih pending, ke view
        return view('panitia.dashboard', [
            'pemilih' => $pemilih,
            'kandidat' => $kandidat,
            'pemilihPending' => $pemilihPending
        ]);
    }

    public function validasi(User $user)
    {
        $user->validasi = 'Tervalidasi';
        $user->save();
        return back()->with('success', 'User berhasil divalidasi.');
    }

    public function hapus(User $user)
    {
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}