<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kandidat;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
{
    $kandidat = \App\Models\Kandidat::all();
    $sekarang = now();
    $mulai = \App\Models\Pengaturan::where('key', 'mulai_voting')->value('value');
    $selesai = \App\Models\Pengaturan::where('key', 'selesai_voting')->value('value');

    $periodeAktif = ($mulai && $selesai) && ($sekarang->between($mulai, $selesai));

    return view('dashboard', [
        'kandidat' => $kandidat,
        'periodeAktif' => $periodeAktif,
        'jadwalMulai' => $mulai,
        'jadwalSelesai' => $selesai,
    ]);
}
    public function vote(Kandidat $kandidat)
    {
        $user = Auth::user();

        // Cek apakah user sudah pernah memilih
        if ($user->has_voted) {
            return back()->with('error', 'Anda sudah menggunakan hak suara Anda!');
        }

        // Simpan data suara ke tabel 'votes'
        Vote::create([
            'user_id' => $user->id,
            'kandidat_id' => $kandidat->id,
        ]);

        // Tandai user sebagai sudah memilih
        $user->has_voted = true;
        $user->save();
        
        // Beri pesan sukses
        return back()->with('success', 'Terima kasih! Suara Anda untuk ' . $kandidat->nama_ketua . ' telah dicatat.');
    }
}