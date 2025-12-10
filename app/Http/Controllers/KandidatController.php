<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KandidatController extends Controller
{
    /**
     * Menampilkan halaman daftar kandidat untuk admin dan publik.
     */
    public function index()
    {
        // 1. Ambil semua data dari tabel kandidat
        $semuaKandidat = Kandidat::latest()->get();

        // 2. Kirim data tersebut ke view dengan nama variabel 'kandidatList'
        // Ini akan memperbaiki error "Undefined variable $kandidatList"
        return view('kandidat.index', ['kandidatList' => $semuaKandidat]);
    }

    /**
     * Menampilkan form untuk menambah kandidat baru.
     */
    public function create()
    {
        return view('kandidat.create');
    }

    /**
     * Menyimpan data kandidat baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ketua' => 'required|string|max:255',
            'nama_wakil' => 'required|string|max:255',
            'visi_misi' => 'required|string',
            'nomor_urut' => 'required|integer|unique:kandidat',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $namaFile = time() . '_' . $request->file('foto')->getClientOriginalName();
        $request->file('foto')->storeAs('public/foto_kandidat', $namaFile);

        Kandidat::create([
            'nama_ketua' => $request->nama_ketua,
            'nama_wakil' => $request->nama_wakil,
            'visi_misi' => $request->visi_misi,
            'nomor_urut' => $request->nomor_urut,
            'foto' => $namaFile,
        ]);

        // Kembali ke halaman daftar kandidat setelah berhasil
        return redirect()->route('kandidat.index')->with('success', 'Kandidat baru berhasil ditambahkan!');
    }

    /**
     * Menghapus data kandidat dari database.
     */
    public function destroy(Kandidat $kandidat)
    {
        // Hapus file foto dari storage agar tidak menjadi sampah
        if ($kandidat->foto && Storage::exists('public/foto_kandidat/' . $kandidat->foto)) {
            Storage::delete('public/foto_kandidat/' . $kandidat->foto);
        }

        $namaKandidat = $kandidat->nama_ketua;
        $kandidat->delete();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Kandidat ' . $namaKandidat . ' berhasil dihapus.');
    }
}