<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananAdminController extends Controller
{
    public function index()
    {
        $items = Layanan::orderBy('urutan')->paginate(20);
        return view('admin.layanan_admin.index', compact('items'));
    }
    public function create()
    {
        return view('admin.layanan_admin.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate(['nama'=>'required']);
        $data = $request->only(['nama','deskripsi_singkat','deskripsi','sdg_list','urutan']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('layanan','public');
        }
        Layanan::create($data);
        return redirect()->route('admin.layanan-admin.index')->with('success','Layanan ditambahkan.');
    }
    public function edit(Layanan $layananAdmin)
    {
        return view('admin.layanan_admin.form', ['item' => $layananAdmin]);
    }
    public function update(Request $request, Layanan $layananAdmin)
    {
        $data = $request->only(['nama','deskripsi_singkat','deskripsi','sdg_list','urutan']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('layanan','public');
        }
        $layananAdmin->update($data);
        return redirect()->route('admin.layanan-admin.index')->with('success','Layanan diperbarui.');
    }
    public function destroy(Layanan $layananAdmin)
    {
        $layananAdmin->delete();
        return redirect()->route('admin.layanan-admin.index')->with('success','Layanan dihapus.');
    }
}
