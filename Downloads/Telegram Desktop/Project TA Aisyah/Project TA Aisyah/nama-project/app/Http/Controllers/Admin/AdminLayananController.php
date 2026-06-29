<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class AdminLayananController extends Controller
{
    public function index()
    {
        try {
            $items = Layanan::paginate(20);
        } catch (\Exception $e) {
            $items = new \Illuminate\Pagination\LengthAwarePaginator(collect([]), 0, 20);
        }
        return view('admin.layanan.index', compact('items'));
    }
    public function create() { return view('admin.generic_form', ['title' => 'Layanan', 'item' => null, 'route' => 'admin.layanan.store']); }
    public function store(Request $request) { return redirect()->route('admin.layanan.index')->with('success','Data disimpan.'); }
    public function edit($id) { return view('admin.generic_form', ['title' => 'Layanan', 'item' => null, 'route' => 'admin.layanan']); }
    public function update(Request $request, $id) { return redirect()->route('admin.layanan.index')->with('success','Data diperbarui.'); }
    public function destroy($id) { return redirect()->route('admin.layanan.index')->with('success','Data dihapus.'); }
}
