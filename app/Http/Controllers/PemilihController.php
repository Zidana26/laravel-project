<?php

namespace App\Http\Controllers;

use App\Models\Pemilih;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class PemilihController extends Controller
{
    //fungsi index
    public function index():View
    {
        //mengambil semua data di model Pemilih
        $data = Pemilih::all();

        //mengirimkan data ke view v_DaftarPemilih
        return view('v_DaftarPemilih', compact('data'));
    }
}
