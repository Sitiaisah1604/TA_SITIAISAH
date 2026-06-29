<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Mitra;

class MitraController extends Controller
{
    public function index()
    {
        $mitra           = Mitra::paginate(20);
        $countPemerintah = Mitra::where('kategori','Pemerintahan/Badan')->count();
        $countUmkm       = Mitra::where('kategori','Perusahaan/UMKM')->count();
        $countYayasan    = Mitra::where('kategori','Yayasan/LSM')->count();
        $countSekolah    = Mitra::where('kategori','Sekolah/Pesantren')->count();
        return view('frontend.mitra', compact(
            'mitra','countPemerintah','countUmkm','countYayasan','countSekolah'
        ));
    }
    public function show($id)
    {
        $item = Mitra::findOrFail($id);
        return view('frontend.mitra_show', compact('item'));
    }
}
