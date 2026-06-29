@extends('layouts.app')
@section('title','Mitra Kegiatan (Admin)')
@section('content')
<div class="page-top">
  <h1 class="page-title">Mitra Kegiatan</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Mitra Kegiatan</span>
  </div>
</div>

{{-- Stat Cards --}}
<div class="mitra-grid">
  <div class="mitra-stat ms-teal">
    <div class="mitra-stat-icon"><i class="fa-solid fa-building-columns"></i></div>
    <div><div style="font-size:12px;opacity:.85;margin-bottom:3px;">Pemerintah/Badan</div><div style="font-size:30px;font-weight:700;">{{ $countPemerintah }}</div></div>
  </div>
  <div class="mitra-stat ms-orange">
    <div class="mitra-stat-icon"><i class="fa-solid fa-chart-pie"></i></div>
    <div><div style="font-size:12px;opacity:.85;margin-bottom:3px;">Perusahaan/UMKM</div><div style="font-size:30px;font-weight:700;">{{ $countUmkm }}</div></div>
  </div>
  <div class="mitra-stat ms-purple">
    <div class="mitra-stat-icon"><i class="fa-solid fa-handshake"></i></div>
    <div><div style="font-size:12px;opacity:.85;margin-bottom:3px;">Yayasan/LSM</div><div style="font-size:30px;font-weight:700;">{{ $countYayasan }}</div></div>
  </div>
  <div class="mitra-stat ms-green">
    <div class="mitra-stat-icon"><i class="fa-solid fa-school"></i></div>
    <div><div style="font-size:12px;opacity:.85;margin-bottom:3px;">Sekolah/Pesantren</div><div style="font-size:30px;font-weight:700;">{{ $countSekolah }}</div></div>
  </div>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
  <div class="pagi" style="margin:0;flex:1;">
    <span>Halaman</span>
    <button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button>
    <button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
    <input class="pagi-num" type="number" value="{{ $mitra->currentPage() }}">
    <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button>
    <button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
    <span>dari {{ $mitra->lastPage() }}</span>
    <span style="margin-left:8px;">Data {{ $mitra->firstItem()??0 }} ke {{ $mitra->lastItem()??0 }} dari {{ $mitra->total() }}</span>
    <select class="pagi-perpage" style="margin-left:8px;"><option>20</option></select>
  </div>
  <a href="{{ route('admin.mitra.create') }}" class="btn btn-primary" style="white-space:nowrap;">
    <i class="fa-solid fa-plus"></i> Tambah Mitra
  </a>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th></th><th>Nama Mitra</th><th>Kategori Mitra</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($mitra as $i=>$m)
        <tr>
          <td style="color:var(--muted);">{{ $mitra->firstItem()+$i }}.</td>
          <td><strong>{{ $m->nama }}</strong></td>
          <td><span class="badge badge-blue">{{ $m->kategori }}</span></td>
          <td><div style="display:flex;gap:4px;">
            <button class="tool-btn btn-xs" title="Detail"><i class="fa-solid fa-magnifying-glass"></i></button>
            <a href="{{ route('admin.mitra.edit',$m->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
            <form action="{{ route('admin.mitra.destroy',$m->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
              @csrf @method('DELETE')
              <button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button>
            </form>
          </div></td>
        </tr>
        @empty
        <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--muted);">Belum ada mitra.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
