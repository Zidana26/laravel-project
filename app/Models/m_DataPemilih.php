<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_DataPemilih extends Model
{
    use HasFactory;
    // nama tabel
    protected $table='users';
    protected $fillable=['nama', 'nim', 'prodi', 'foto', 'validasi', ];
}
