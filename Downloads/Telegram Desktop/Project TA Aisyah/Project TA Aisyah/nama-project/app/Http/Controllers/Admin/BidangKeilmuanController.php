<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BidangKeilmuan;
use Illuminate\Http\Request;

class BidangKeilmuanController extends Controller
{
    public function index()
    {
        $items = BidangKeilmuan::orderBy('urutan')->paginate(20);
        return view('admin.bidang_keilmuan.index', compact('items'));
    }
    public function create()
    {
        return view('admin.bidang_keilmuan.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate(['nama'=>'required']);
        BidangKeilmuan::create($request->only(['nama','urutan']));
        return redirect()->route('admin.bidang-keilmuan.index')->with('success','Bidang keilmuan ditambahkan.');
    }
    public function edit(BidangKeilmuan $bidangKeilmuan)
    {
        return view('admin.bidang_keilmuan.form', ['item' => $bidangKeilmuan]);
    }
    public function update(Request $request, BidangKeilmuan $bidangKeilmuan)
    {
        $bidangKeilmuan->update($request->only(['nama','urutan']));
        return redirect()->route('admin.bidang-keilmuan.index')->with('success','Bidang keilmuan diperbarui.');
    }
    public function destroy(BidangKeilmuan $bidangKeilmuan)
    {
        $bidangKeilmuan->delete();
        return redirect()->route('admin.bidang-keilmuan.index')->with('success','Bidang keilmuan dihapus.');
    }
}
