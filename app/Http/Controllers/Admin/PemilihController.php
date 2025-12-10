<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // Jangan lupa import model User

class PemilihController extends Controller
{
    public function index()
    {
        // Ambil semua pengguna dengan peran 'user'
        $pemilih = User::where('role', 'user')->get();

        // Arahkan ke view dan kirim datanya
        return view('admin.pemilih.index', ['pemilih' => $pemilih]);
    }
}