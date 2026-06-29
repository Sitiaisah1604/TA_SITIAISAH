<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\KategoriMitra;
use Illuminate\Http\Request;

class KategoriMitraController extends Controller
{
    public function index()
    {
        $items = KategoriMitra::paginate(20);
        return view('admin.kategori_mitra.index', compact('items'));
    }
    public function create()
    {
        return view('admin.kategori_mitra.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate(['nama'=>'required']);
        KategoriMitra::create($request->only(['nama']));
        return redirect()->route('admin.kategori-mitra.index')->with('success','Kategori mitra ditambahkan.');
    }
    public function edit(KategoriMitra $kategoriMitra)
    {
        return view('admin.kategori_mitra.form', ['item' => $kategoriMitra]);
    }
    public function update(Request $request, KategoriMitra $kategoriMitra)
    {
        $kategoriMitra->update($request->only(['nama']));
        return redirect()->route('admin.kategori-mitra.index')->with('success','Kategori mitra diperbarui.');
    }
    public function destroy(KategoriMitra $kategoriMitra)
    {
        $kategoriMitra->delete();
        return redirect()->route('admin.kategori-mitra.index')->with('success','Kategori mitra dihapus.');
    }
}
