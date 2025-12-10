<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    use HasFactory;
    public function votes()
{
    return $this->hasMany(Vote::class);
}

    /**
     * Tentukan nama tabel jika nama tabel Anda bukan 'kandidats'.
     * Sesuaikan 'kandidat' dengan nama tabel Anda jika berbeda.
     */
    protected $table = 'kandidat';

    /**
     * Kolom yang boleh diisi saat membuat data baru.
     * Sesuaikan dengan kolom di tabel kandidat Anda.
     */
    protected $fillable = [
        'nama_ketua',
        'nama_wakil',
        'foto',
        'visi_misi',
        'nomor_urut',
    ];
}