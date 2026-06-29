<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use Illuminate\Http\Request;

class AdminMitraController extends Controller
{
    public function index()
    {
        $mitra           = Mitra::paginate(20);
        $countPemerintah = Mitra::where('kategori','Pemerintahan/Badan')->count();
        $countUmkm       = Mitra::where('kategori','Perusahaan/UMKM')->count();
        $countYayasan    = Mitra::where('kategori','Yayasan/LSM')->count();
        $countSekolah    = Mitra::where('kategori','Sekolah/Pesantren')->count();
        return view('admin.mitra.index', compact(
            'mitra','countPemerintah','countUmkm','countYayasan','countSekolah'
        ));
    }

    public function create()
    {
        return view('admin.mitra.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $request->validate(['nama'=>'required','kategori'=>'required']);
        $data = $request->only(['nama','kategori','deskripsi']);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('mitra','public');
        }
        Mitra::create($data);
        return redirect()->route('mitra')->with('success','Mitra berhasil ditambahkan.');
    }

    public function edit(Mitra $mitra)
    {
        return view('admin.mitra.form', ['item' => $mitra]);
    }

    public function update(Request $request, Mitra $mitra)
    {
        $data = $request->only(['nama','kategori','deskripsi']);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('mitra','public');
        }
        $mitra->update($data);
        return redirect()->route('mitra')->with('success','Mitra berhasil diperbarui.');
    }

    public function destroy(Mitra $mitra)
    {
        $mitra->delete();
        return redirect()->route('mitra')->with('success','Mitra dihapus.');
    }
}
