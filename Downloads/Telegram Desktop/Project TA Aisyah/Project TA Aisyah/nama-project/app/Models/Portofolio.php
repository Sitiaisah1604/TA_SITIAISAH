<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

// Path: app/Models/Portofolio.php

class Portofolio extends Model {
    protected $fillable = [
        'judul', 'tanggal', 'deskripsi', 'gambar',
        'url', 'foto_karya', 'foto_kegiatan',
        'sdg_terkait', 'mitra', 'kategori_mitra',
        'bidang_penerapan',
        'tahun', 'mahasiswa', 'dosen', 'status',
    ];
    protected $casts = ['tanggal' => 'date'];
}