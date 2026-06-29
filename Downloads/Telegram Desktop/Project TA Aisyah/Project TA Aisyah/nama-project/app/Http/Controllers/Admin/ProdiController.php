<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $items = Prodi::paginate(20);
        return view('admin.prodi.index', compact('items'));
    }
    public function create()
    {
        return view('admin.prodi.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate(['nama'=>'required']);
        Prodi::create($request->only(['nama','singkatan']));
        return redirect()->route('admin.prodi.index')->with('success','Prodi ditambahkan.');
    }
    public function edit(Prodi $prodi)
    {
        return view('admin.prodi.form', ['item' => $prodi]);
    }
    public function update(Request $request, Prodi $prodi)
    {
        $prodi->update($request->only(['nama','singkatan']));
        return redirect()->route('admin.prodi.index')->with('success','Prodi diperbarui.');
    }
    public function destroy(Prodi $prodi)
    {
        $prodi->delete();
        return redirect()->route('admin.prodi.index')->with('success','Prodi dihapus.');
    }
}
