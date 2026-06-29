<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Tahun;
use Illuminate\Http\Request;

class TahunController extends Controller
{
    public function index()
    {
        $items = Tahun::orderBy('tahun','desc')->paginate(20);
        return view('admin.tahun.index', compact('items'));
    }
    public function create()
    {
        return view('admin.tahun.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate(['tahun'=>'required|integer|min:2000|max:2099']);
        Tahun::create($request->only(['tahun']));
        return redirect()->route('admin.tahun.index')->with('success','Tahun ditambahkan.');
    }
    public function edit(Tahun $tahun)
    {
        return view('admin.tahun.form', ['item' => $tahun]);
    }
    public function update(Request $request, Tahun $tahun)
    {
        $tahun->update($request->only(['tahun']));
        return redirect()->route('admin.tahun.index')->with('success','Tahun diperbarui.');
    }
    public function destroy(Tahun $tahun)
    {
        $tahun->delete();
        return redirect()->route('admin.tahun.index')->with('success','Tahun dihapus.');
    }
}
