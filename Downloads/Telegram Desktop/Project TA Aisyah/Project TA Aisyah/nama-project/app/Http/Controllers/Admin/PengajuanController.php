<?php
namespace App\Http\Controllers\Admin;

// Path: app/Http/Controllers/Admin/PengajuanController.php

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use App\Models\Kepakaran;
use App\Models\Sdg;
use App\Models\BidangPenerapan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        $items = Portofolio::latest()->paginate(20);
        return view('admin.pengajuan.index', compact('items'));
    }

    public function create()
    {
        $dosenList       = Kepakaran::where('ditampilkan', true)->orderBy('nama')->get();
        $sdgList         = Sdg::orderBy('nomor')->get();
        $bidangPenerapan = BidangPenerapan::orderBy('nama')->get();

        return view('admin.portofolio.form', [
            'item'            => null,
            'dosenList'       => $dosenList,
            'sdgList'         => $sdgList,
            'bidangPenerapan' => $bidangPenerapan,
            'selectedSdgNos'  => [],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'url'       => 'nullable|url|max:500',
        ]);

        $sdgTerkait = '';
        if ($request->has('sdg_ids') && is_array($request->sdg_ids)) {
            $sdgs       = Sdg::whereIn('id', $request->sdg_ids)->orderBy('nomor')->get();
            $sdgTerkait = $sdgs->map(fn($s) => 'SDG '.$s->nomor)->implode(', ');
        }

        $data = $request->only([
            'judul', 'tanggal', 'deskripsi',
            'mitra', 'kategori_mitra', 'bidang_penerapan',
            'tahun', 'mahasiswa', 'dosen', 'status', 'url',
        ]);
        $data['sdg_terkait'] = $sdgTerkait;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('portofolio', 'public');
        }
        if ($request->hasFile('foto_karya')) {
            $data['foto_karya'] = $request->file('foto_karya')->store('portofolio/karya', 'public');
        }
        if ($request->hasFile('foto_kegiatan')) {
            $data['foto_kegiatan'] = $request->file('foto_kegiatan')->store('portofolio/kegiatan', 'public');
        }

        Portofolio::create($data);
        return redirect()->route('admin.pengajuan.index')->with('success', 'Pengajuan berhasil ditambahkan.');
    }

    public function edit(Portofolio $pengajuan)
    {
        $dosenList       = Kepakaran::where('ditampilkan', true)->orderBy('nama')->get();
        $sdgList         = Sdg::orderBy('nomor')->get();
        $bidangPenerapan = BidangPenerapan::orderBy('nama')->get();

        $selectedSdgNos = [];
        if ($pengajuan->sdg_terkait) {
            preg_match_all('/SDG\s*(\d+)/', $pengajuan->sdg_terkait, $m);
            $selectedSdgNos = array_map(fn($n) => str_pad($n, 2, '0', STR_PAD_LEFT), $m[1]);
        }

        return view('admin.portofolio.form', [
            'item'            => $pengajuan,
            'dosenList'       => $dosenList,
            'sdgList'         => $sdgList,
            'bidangPenerapan' => $bidangPenerapan,
            'selectedSdgNos'  => $selectedSdgNos,
        ]);
    }

    public function update(Request $request, Portofolio $pengajuan)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'url'       => 'nullable|url|max:500',
        ]);

        $sdgTerkait = '';
        if ($request->has('sdg_ids') && is_array($request->sdg_ids)) {
            $sdgs       = Sdg::whereIn('id', $request->sdg_ids)->orderBy('nomor')->get();
            $sdgTerkait = $sdgs->map(fn($s) => 'SDG '.$s->nomor)->implode(', ');
        }

        $data = $request->only([
            'judul', 'tanggal', 'deskripsi',
            'mitra', 'kategori_mitra', 'bidang_penerapan',
            'tahun', 'mahasiswa', 'dosen', 'status', 'url',
        ]);
        $data['sdg_terkait'] = $sdgTerkait;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('portofolio', 'public');
        }
        if ($request->hasFile('foto_karya')) {
            $data['foto_karya'] = $request->file('foto_karya')->store('portofolio/karya', 'public');
        }
        if ($request->hasFile('foto_kegiatan')) {
            $data['foto_kegiatan'] = $request->file('foto_kegiatan')->store('portofolio/kegiatan', 'public');
        }

        $pengajuan->update($data);
        return redirect()->route('admin.pengajuan.index')->with('success', 'Pengajuan diperbarui.');
    }

    public function destroy(Portofolio $pengajuan)
    {
        $pengajuan->delete();
        return redirect()->route('admin.pengajuan.index')->with('success', 'Pengajuan dihapus.');
    }
}