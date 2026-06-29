@extends('layouts.app')
@section('title','Daftar Layanan')
@section('content')
<div class="page-top">
  <h1 class="page-title">Daftar Layanan</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Daftar Layanan</span></div>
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
  <a href="{{ route('admin.layanan-admin.create') }}" class="btn btn-primary" style="white-space:nowrap;">
    <i class="fa-solid fa-plus"></i> Tambah Layanan
  </a>
</div>
<div class="card">
  <div class="table-wrap"><table>
    <thead><tr><th>Urutan</th><th>Nama Lembaga</th><th>Deskripsi & SDG</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $i=>$item)
    <tr>
      <td>{{ $item->urutan ?? $loop->iteration }}</td>
      <td><strong>{{ $item->nama }}</strong></td>
      <td style="font-size:12.5px;color:var(--muted);max-width:480px;line-height:1.8;">
        {{ $item->deskripsi_singkat }}<br>
        @if($item->sdg_list)
        <span style="font-weight:500;color:var(--text);">Mendukung:</span>
        @foreach(array_slice(explode(',', $item->sdg_list), 0, 3) as $s)
          <span>{{ trim($s) }}</span><br>
        @endforeach
        @endif
      </td>
      <td><div style="display:flex;gap:4px;">
        <button class="tool-btn btn-xs" title="Detail"><i class="fa-solid fa-magnifying-glass"></i></button>
        <a href="{{ route('admin.layanan-admin.edit',$item->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
        <form action="{{ route('admin.layanan-admin.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--muted);">Belum ada layanan.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
