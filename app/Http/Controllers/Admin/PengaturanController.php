<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $mulai = Pengaturan::where('key', 'mulai_voting')->first();
        $selesai = Pengaturan::where('key', 'selesai_voting')->first();
        return view('admin.pengaturan.index', compact('mulai', 'selesai'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'mulai_voting' => 'required|date',
            'selesai_voting' => 'required|date|after_or_equal:mulai_voting',
        ]);

        Pengaturan::updateOrCreate(['key' => 'mulai_voting'], ['value' => $request->mulai_voting]);
        Pengaturan::updateOrCreate(['key' => 'selesai_voting'], ['value' => $request->selesai_voting]);

        return back()->with('success', 'Jadwal pemilihan berhasil diperbarui.');
    }
}