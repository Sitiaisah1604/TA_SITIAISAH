<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Sdg;
use Illuminate\Http\Request;

class SdgController extends Controller
{
    public function index()
    {
        $items = Sdg::orderBy('nomor')->paginate(20);
        return view('admin.sdg.index', compact('items'));
    }
    public function create()
    {
        return view('admin.sdg.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate(['nomor'=>'required','nama'=>'required']);
        Sdg::create($request->only(['nomor','nama','warna']));
        return redirect()->route('admin.sdg.index')->with('success','SDG ditambahkan.');
    }
    public function edit(Sdg $sdg)
    {
        return view('admin.sdg.form', ['item' => $sdg]);
    }
    public function update(Request $request, Sdg $sdg)
    {
        $sdg->update($request->only(['nomor','nama','warna']));
        return redirect()->route('admin.sdg.index')->with('success','SDG diperbarui.');
    }
    public function destroy(Sdg $sdg)
    {
        $sdg->delete();
        return redirect()->route('admin.sdg.index')->with('success','SDG dihapus.');
    }
}
