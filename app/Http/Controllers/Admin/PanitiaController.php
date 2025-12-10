<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PanitiaController extends Controller
{
    public function index()
    {
        // Ambil semua pengguna dengan peran 'panitia'
        $panitiaList = User::where('role', 'panitia')->get();

        // Tampilkan view dan kirim datanya
        return view('admin.panitia.index', ['panitiaList' => $panitiaList]);
    }
}