@extends('layouts.app')
@section('title','Bidang Penerapan')
@section('content')
<div class="page-top">
  <h1 class="page-title">Bidang Penerapan</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Bidang Penerapan</span></div>
</div>

<div class="search-row">
  <input type="text" class="search-input" id="si" placeholder="Cari">
  <select class="search-sel"><option>Semua</option></select>
  <button class="search-btn" onclick="document.querySelectorAll('tbody tr').forEach(r=>r.style.display=r.textContent.toLowerCase().includes(document.getElementById('si').value.toLowerCase())?'':'none')">Cari</button>
</div>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
  <div class="pagi" style="margin:0;flex:1;">
    <span>Data {{ $items->firstItem()??0 }} ke {{ $items->lastItem()??0 }} dari {{ $items->total() }}</span>
    <select class="pagi-perpage" style="margin-left:8px;"><option>20</option></select>
  </div>
  <a href="{{ route('admin.bidang-penerapan.create') }}" class="btn btn-primary" style="white-space:nowrap;">
    <i class="fa-solid fa-plus"></i> Tambah Bidang Penerapan
  </a>
</div>
<div class="card" style="max-width:580px;">
  <div class="table-wrap"><table>
    <thead><tr><th>ID</th><th>Nama</th><th>Urutan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
    <tr>
      <td style="color:var(--muted);">{{ $item->id }}</td>
      <td><strong>{{ $item->nama }}</strong></td>
      <td>{{ $item->urutan ?? $loop->iteration }}</td>
      <td><div style="display:flex;gap:4px;">
        <button class="tool-btn btn-xs"><i class="fa-solid fa-magnifying-glass"></i></button>
        <a href="{{ route('admin.bidang-penerapan.edit',$item->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
        <form action="{{ route('admin.bidang-penerapan.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--muted);">
      Belum ada data bidang penerapan.
      <a href="{{ route('admin.bidang-penerapan.create') }}" style="color:var(--blue);">Tambah sekarang</a>
    </td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
