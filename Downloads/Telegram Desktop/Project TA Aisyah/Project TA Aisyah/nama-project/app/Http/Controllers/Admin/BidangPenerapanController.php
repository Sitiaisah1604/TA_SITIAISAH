<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BidangPenerapan;
use Illuminate\Http\Request;

class BidangPenerapanController extends Controller
{
    public function index()
    {
        $items = BidangPenerapan::orderBy('urutan')->paginate(20);
        return view('admin.bidang_penerapan.index', compact('items'));
    }
    public function create()
    {
        return view('admin.bidang_penerapan.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate(['nama'=>'required']);
        BidangPenerapan::create($request->only(['nama','urutan']));
        return redirect()->route('admin.bidang-penerapan.index')->with('success','Bidang penerapan ditambahkan.');
    }
    public function edit(BidangPenerapan $bidangPenerapan)
    {
        return view('admin.bidang_penerapan.form', ['item' => $bidangPenerapan]);
    }
    public function update(Request $request, BidangPenerapan $bidangPenerapan)
    {
        $bidangPenerapan->update($request->only(['nama','urutan']));
        return redirect()->route('admin.bidang-penerapan.index')->with('success','Bidang penerapan diperbarui.');
    }
    public function destroy(BidangPenerapan $bidangPenerapan)
    {
        $bidangPenerapan->delete();
        return redirect()->route('admin.bidang-penerapan.index')->with('success','Bidang penerapan dihapus.');
    }
}
