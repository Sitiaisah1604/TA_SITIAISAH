<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kepakaran;
use Illuminate\Http\Request;

class AdminKeparanController extends Controller
{
    public function index()
    {
        $items = Kepakaran::orderBy('nama')->paginate(20);
        return view('admin.kepakaran.index', compact('items'));
    }

    public function create()
    {
        return view('admin.kepakaran.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'bidang' => 'required|string|max:255',
        ]);
        $data = $request->only([
            'nama','gelar_depan','gelar_belakang',
            'bidang','email','prodi','judul_ta',
        ]);
        $data['ditampilkan'] = $request->boolean('ditampilkan', true);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kepakaran','public');
        }
        Kepakaran::create($data);
        return redirect()->route('kepakaran')->with('success','Kepakaran berhasil ditambahkan.');
    }

    public function edit(Kepakaran $kepakaran)
    {
        return view('admin.kepakaran.form', ['item' => $kepakaran]);
    }

    public function update(Request $request, Kepakaran $kepakaran)
    {
        $data = $request->only([
            'nama','gelar_depan','gelar_belakang',
            'bidang','email','prodi','judul_ta',
        ]);
        $data['ditampilkan'] = $request->boolean('ditampilkan', true);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kepakaran','public');
        }
        $kepakaran->update($data);
        return redirect()->route('kepakaran')->with('success','Kepakaran berhasil diperbarui.');
    }

    public function destroy(Kepakaran $kepakaran)
    {
        $kepakaran->delete();
        return redirect()->route('kepakaran')->with('success','Kepakaran dihapus.');
    }
}
