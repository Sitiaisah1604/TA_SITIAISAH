<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Kepakaran;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $items = Kepakaran::orderBy('nama')->paginate(20);
        return view('admin.dosen.index', compact('items'));
    }
    public function create()
    {
        return view('admin.dosen.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate(['nama'=>'required','bidang'=>'required']);
        $data = $request->only(['nama','gelar_depan','gelar_belakang','bidang','email','prodi','ditampilkan']);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('dosen','public');
        }
        Kepakaran::create($data);
        return redirect()->route('admin.dosen.index')->with('success','Dosen ditambahkan.');
    }
    public function edit(Kepakaran $dosen)
    {
        return view('admin.dosen.form', ['item' => $dosen]);
    }
    public function update(Request $request, Kepakaran $dosen)
    {
        $data = $request->only(['nama','gelar_depan','gelar_belakang','bidang','email','prodi','ditampilkan']);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('dosen','public');
        }
        $dosen->update($data);
        return redirect()->route('admin.dosen.index')->with('success','Dosen diperbarui.');
    }
    public function destroy(Kepakaran $dosen)
    {
        $dosen->delete();
        return redirect()->route('admin.dosen.index')->with('success','Dosen dihapus.');
    }
}
