@extends('layouts.app')
@section('title','Pengajuan')
@section('content')

<div class="page-top">
  <h1 class="page-title">Pengajuan</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><span>Pengajuan</span>
  </div>
</div>


{{-- STATUS FILTER --}}
<div class="status-filter">
  <strong>Status</strong>
  <label><input type="radio" name="status" value="dicek" checked onchange="filterStatus(this.value)"> Dicek</label>
  <label><input type="radio" name="status" value="tampil" onchange="filterStatus(this.value)"> Tampil</label>
  <label><input type="radio" name="status" value="batal" onchange="filterStatus(this.value)"> Batal</label>
</div>

<div class="search-row">
  <input type="text" class="search-input" placeholder="Cari" id="srchInp">
  <select class="search-sel"><option>Semua</option><option>Judul</option><option>Mahasiswa</option><option>Dosen</option></select>
  <button class="search-btn" onclick="doSearch()">Cari</button>
</div>

{{-- BUTTON TAMBAH PENGAJUAN — BIRU, DI ATAS TABEL --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
  <div class="pagi" style="margin:0;flex:1;">
    <span>Halaman</span>
    <button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button>
    <button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
    <input class="pagi-num" type="number" value="{{ $items->currentPage() }}">
    <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button>
    <button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
    <span>dari {{ $items->lastPage() }}</span>
    <span style="margin-left:8px;">Data {{ $items->firstItem()??0 }} ke {{ $items->lastItem()??0 }} dari {{ $items->total() }}</span>
    <select class="pagi-perpage" style="margin-left:8px;"><option>20</option><option>40</option></select>
  </div>
  {{-- BUTTON BIRU TAMBAH PENGAJUAN --}}
  <a href="{{ route('admin.pengajuan.create') }}"
     class="btn btn-primary"
     style="white-space:nowrap;padding:9px 20px;font-size:13.5px;">
    <i class="fa-solid fa-plus"></i> Tambah Pengajuan
  </a>
</div>

{{-- TABEL --}}
<div class="card">
  <div class="table-wrap">
    <table id="tblPengajuan">
      <thead>
        <tr>
          <th>ID</th>
          <th>Tahun</th>
          <th>Mahasiswa</th>
          <th>Dosen</th>
          <th>Judul</th>
          <th>Mendukung SDG</th>
          <th>Nama Mitra</th>
          <th>Kategori Mitra</th>
          <th>Foto Unggulan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
        <tr data-status="{{ strtolower($item->status ?? 'dicek') }}">
          <td>{{ $item->id }}</td>
          <td>{{ $item->tahun ?? '-' }}</td>
          <td>{{ $item->mahasiswa ?? '-' }}</td>
          <td style="font-size:12.5px;">{{ $item->dosen ?? '-' }}</td>
          <td style="max-width:220px;font-size:13px;">
            <a href="{{ route('portofolio.show', $item->id) }}"
               style="color:var(--blue);text-decoration:none;font-weight:500;">
              {{ $item->judul }}
            </a>
          </td>
          <td>
            @if($item->sdg_terkait)
              @foreach(explode(',', $item->sdg_terkait) as $s)
                <span class="sdg-tag sdg-green" style="font-size:11px;">{{ trim($s) }}</span>
              @endforeach
            @else <span style="color:var(--muted);">-</span>
            @endif
          </td>
          <td>{{ $item->mitra ?? '-' }}</td>
          <td>
            @if($item->kategori_mitra)
              <span class="badge badge-blue" style="font-size:11.5px;">{{ $item->kategori_mitra }}</span>
            @else <span style="color:var(--muted);">-</span>
            @endif
          </td>
          <td>
            @if($item->gambar)
              <img src="{{ asset('storage/'.$item->gambar) }}"
                   style="width:90px;height:56px;object-fit:cover;border-radius:6px;border:1px solid var(--border);"
                   onerror="this.style.display='none'">
            @else
              <span style="color:var(--muted);font-size:12px;">Belum ada</span>
            @endif
          </td>
          <td>
            <span class="badge {{ ($item->status??'')=='Tampil'?'badge-green':(($item->status??'')=='Batal'?'badge-orange':'badge-gray') }}">
              {{ $item->status ?? 'Dicek' }}
            </span>
          </td>
          <td>
            <div style="display:flex;gap:4px;">
              <a href="{{ route('portofolio.show', $item->id) }}" class="tool-btn btn-xs" title="Detail">
                <i class="fa-solid fa-magnifying-glass"></i>
              </a>
              <a href="{{ route('admin.pengajuan.edit', $item->id) }}" class="tool-btn btn-xs" title="Edit">
                <i class="fa-solid fa-pen"></i>
              </a>
              <form action="{{ route('admin.pengajuan.destroy', $item->id) }}" method="POST"
                    onsubmit="return confirm('Hapus pengajuan ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="tool-btn btn-xs" style="color:#dc2626;" title="Hapus">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="11" style="text-align:center;padding:48px;color:var(--muted);">
            <i class="fa-solid fa-folder-open" style="font-size:36px;opacity:.3;display:block;margin-bottom:10px;"></i>
            Belum ada data pengajuan.
            <br><br>
            <a href="{{ route('admin.pengajuan.create') }}" class="btn btn-primary btn-sm">
              <i class="fa-solid fa-plus"></i> Tambah Sekarang
            </a>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
@push('scripts')
<script>
function doSearch(){
  const q=document.getElementById('srchInp').value.toLowerCase();
  document.querySelectorAll('#tblPengajuan tbody tr').forEach(r=>{
    r.style.display=r.textContent.toLowerCase().includes(q)?'':'none';
  });
}
document.getElementById('srchInp').addEventListener('keyup',e=>{if(e.key==='Enter')doSearch();});

function filterStatus(val){
  document.querySelectorAll('#tblPengajuan tbody tr[data-status]').forEach(r=>{
    r.style.display=(val==='dicek'||r.dataset.status===val)?'':'none';
  });
}
</script>
@endpush
