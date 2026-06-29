<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use App\Models\Kepakaran;
use App\Models\Mitra;
use App\Models\Sdg;

class PortofolioController extends Controller
{
    public function index()
    {
        $kegiatan      = Portofolio::latest()->paginate(20);
        $totalKegiatan = Portofolio::count();
        $totalSdg      = Sdg::count() ?: 6;
        $totalMitra    = Mitra::count();
        $totalAhli     = Kepakaran::count();

        // Ambil semua SDG sebagai lookup [nomor => warna]
        $sdgColors = Sdg::all()->keyBy(fn($s) => str_pad($s->nomor, 2, '0', STR_PAD_LEFT))
                               ->map(fn($s) => ['warna' => $s->warna, 'nama' => $s->nama]);

        return view('frontend.portofolio', compact(
            'kegiatan','totalKegiatan','totalSdg','totalMitra','totalAhli','sdgColors'
        ));
    }

    public function show($id)
    {
        $item = Portofolio::findOrFail($id);
        return view('frontend.portofolio_show', compact('item'));
    }
}
