@extends('layouts.app')
@section('title','Bidang Keilmuan')
@section('content')
<div class="page-top">
  <h1 class="page-title">Bidang Keilmuan</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Bidang Keilmuan</span></div>
</div>

<div class="search-row">
  <input type="text" class="search-input" placeholder="Cari" id="srchInp">
  <select class="search-sel"><option>Semua</option></select>
  <button class="search-btn" onclick="doSearch()">Cari</button>
</div>

<div class="pagi">
  <span>Halaman</span>
  <button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button>
  <button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
  <input class="pagi-num" type="number" value="{{ $items->currentPage() }}">
  <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button>
  <button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
  <span>dari {{ $items->lastPage() }}</span>
  <span style="margin-left:8px;">Data {{ $items->firstItem()??0 }} ke {{ $items->lastItem()??0 }} dari {{ $items->total() }}</span>
  <select class="pagi-perpage" style="margin-left:auto;"><option>20</option><option>40</option></select>
  <a href="{{ route('admin.bidang-keilmuan.create') }}" class="pagi-btn" title="Tambah" style="width:auto;padding:0 10px;text-decoration:none;"><i class="fa-solid fa-plus"></i></a>
</div>
<div class="card" style="max-width:620px;"><div class="table-wrap"><table>
<thead><tr><th>ID Ilmu</th><th>Nama</th><th>Urutan</th><th>Aksi</th></tr></thead>
<tbody>
@forelse($items as $item)
<tr>
  <td>{{ $item->id }}</td>
  <td>{{ $item->nama }}</td>
  <td>{{ $item->urutan ?? $loop->iteration }}</td>
  <td><div style="display:flex;gap:4px;">
    <button class="tool-btn btn-xs"><i class="fa-solid fa-magnifying-glass"></i></button>
    <a href="{{ route('admin.bidang-keilmuan.edit',$item->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
    <form action="{{ route('admin.bidang-keilmuan.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button></form>
  </div></td>
</tr>
@empty
<tr><td colspan="4" style="text-align:center;padding:40px;color:var(--muted);">Belum ada data.</td></tr>
@endforelse
</tbody>
</table></div>
<div class="pagi" style="margin:0;border:none;border-top:1px solid var(--border);">
  <span>Halaman</span><button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button><button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
  <input class="pagi-num" type="number" value="{{ $items->currentPage() }}">
  <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button><button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
  <span>dari {{ $items->lastPage() }}</span>
  <span style="margin-left:8px;">Data {{ $items->firstItem()??0 }} ke {{ $items->lastItem()??0 }} dari {{ $items->total() }}</span>
  <select class="pagi-perpage" style="margin-left:auto;"><option>20</option></select>
  <a href="{{ route('admin.bidang-keilmuan.create') }}" class="pagi-btn" style="width:auto;padding:0 10px;text-decoration:none;"><i class="fa-solid fa-plus"></i></a>
</div></div>
@endsection
@push('scripts')
<script>
function doSearch(){const q=document.getElementById('srchInp').value.toLowerCase();document.querySelectorAll('tbody tr').forEach(r=>r.style.display=r.textContent.toLowerCase().includes(q)?'':'none');}
document.getElementById('srchInp').addEventListener('keyup',e=>{if(e.key==='Enter')doSearch();});
</script>
@endpush
