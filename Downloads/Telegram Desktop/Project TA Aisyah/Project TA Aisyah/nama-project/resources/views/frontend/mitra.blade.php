@extends('layouts.app')
@section('title','Mitra Kegiatan')
@section('content')

<div class="page-top">
  <h1 class="page-title">Mitra Kegiatan</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><span>Mitra Kegiatan</span>
  </div>
</div>

{{-- STAT KATEGORI --}}
<div class="mitra-grid">
  <div class="mitra-stat ms-teal">
    <div class="mitra-stat-icon"><i class="fa-solid fa-building-columns"></i></div>
    <div>
      <div style="font-size:12px;opacity:.85;margin-bottom:3px;">Pemerintah/Badan</div>
      <div style="font-size:32px;font-weight:700;line-height:1;">{{ $countPemerintah }}</div>
    </div>
  </div>
  <div class="mitra-stat ms-orange">
    <div class="mitra-stat-icon"><i class="fa-solid fa-chart-pie"></i></div>
    <div>
      <div style="font-size:12px;opacity:.85;margin-bottom:3px;">Perusahaan/UMKM</div>
      <div style="font-size:32px;font-weight:700;line-height:1;">{{ $countUmkm }}</div>
    </div>
  </div>
  <div class="mitra-stat ms-purple">
    <div class="mitra-stat-icon"><i class="fa-solid fa-handshake"></i></div>
    <div>
      <div style="font-size:12px;opacity:.85;margin-bottom:3px;">Yayasan/LSM</div>
      <div style="font-size:32px;font-weight:700;line-height:1;">{{ $countYayasan }}</div>
    </div>
  </div>
  <div class="mitra-stat ms-green">
    <div class="mitra-stat-icon"><i class="fa-solid fa-school"></i></div>
    <div>
      <div style="font-size:12px;opacity:.85;margin-bottom:3px;">Sekolah/Pesantren</div>
      <div style="font-size:32px;font-weight:700;line-height:1;">{{ $countSekolah }}</div>
    </div>
  </div>
</div>

{{-- PAGINATION --}}
<div class="pagi">
  <span>Halaman</span>
  <button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button>
  <button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
  <input class="pagi-num" type="number" value="{{ $mitra->currentPage() }}">
  <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button>
  <button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
  <span>dari {{ $mitra->lastPage() }}</span>
  <span style="margin-left:8px;">Data {{ $mitra->firstItem()??0 }} ke {{ $mitra->lastItem()??0 }} dari {{ $mitra->total() }}</span>
  <select class="pagi-perpage" style="margin-left:auto;"><option>20</option><option>40</option></select>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:50px;"></th>
          <th>Nama Mitra</th>
          <th>Kategori Mitra</th>
          @auth<th style="width:100px;">Aksi</th>@endauth
        </tr>
      </thead>
      <tbody>
        @forelse($mitra as $i=>$m)
        <tr>
          <td style="color:var(--muted);">{{ $mitra->firstItem()+$i }}.</td>
          <td><strong>{{ $m->nama }}</strong></td>
          <td>
            <span class="badge badge-blue">{{ $m->kategori }}</span>
          </td>
          @auth
          <td>
            <div style="display:flex;gap:5px;">
              <a href="{{ route('admin.mitra.edit',$m->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
              <form action="{{ route('admin.mitra.destroy',$m->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
                @csrf @method('DELETE')
                <button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button>
              </form>
            </div>
          </td>
          @endauth
        </tr>
        @empty
        <tr>
          <td colspan="4" style="text-align:center;padding:40px;color:var(--muted);">
            Belum ada data mitra.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
