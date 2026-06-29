<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Kepakaran;
use App\Models\Portofolio;

class KeparanController extends Controller
{
    public function index()
    {
        $kepakaran = Kepakaran::orderBy('nama')->paginate(60);
        return view('frontend.kepakaran', compact('kepakaran'));
    }

    public function show($id)
    {
        $item = Kepakaran::findOrFail($id);

        // Bangun nama lengkap dosen untuk pencocokan
        $namaLengkap = trim(
            ($item->gelar_depan ? $item->gelar_depan . ' ' : '') .
            $item->nama .
            ($item->gelar_belakang ? ', ' . $item->gelar_belakang : '')
        );

        // Cari semua portofolio yang dibimbing dosen ini
        // Coba cocokkan nama lengkap, nama saja, atau nama dengan gelar
        $portofolios = Portofolio::where(function($q) use ($item, $namaLengkap) {
                $q->where('dosen', 'like', '%' . $item->nama . '%')
                  ->orWhere('dosen', $namaLengkap);
            })
            ->where('status', 'Tampil')
            ->orderBy('tahun', 'desc')
            ->get();

        return view('frontend.kepakaran_show', compact('item', 'portofolios'));
    }
}
