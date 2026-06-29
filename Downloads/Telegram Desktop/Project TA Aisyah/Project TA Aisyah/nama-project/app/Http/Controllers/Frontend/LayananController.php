<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Layanan;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::orderBy('urutan')->get();
        return view('frontend.layanan', compact('layanan'));
    }
    public function show($id)
    {
        $item = Layanan::findOrFail($id);
        return view('frontend.layanan_show', compact('item'));
    }
}
