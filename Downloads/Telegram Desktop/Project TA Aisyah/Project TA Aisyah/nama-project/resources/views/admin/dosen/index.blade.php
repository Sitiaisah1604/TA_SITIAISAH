@extends('layouts.app')
@section('title','Daftar Dosen')
@section('content')
<div class="page-top">
  <h1 class="page-title">Daftar Dosen</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Daftar Dosen</span></div>
</div>

<div class="search-row">
  <input type="text" class="search-input" id="si" placeholder="Cari">
  <select class="search-sel"><option>Semua</option><option>Nama</option><option>Bidang</option></select>
  <button class="search-btn" onclick="document.querySelectorAll('tbody tr').forEach(r=>r.style.display=r.textContent.toLowerCase().includes(document.getElementById('si').value.toLowerCase())?'':'none')">Cari</button>
</div>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
  <div class="pagi" style="margin:0;flex:1;">
    <span>Halaman</span>
    <button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button>
    <button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
    <input class="pagi-num" type="number" value="{{ $items->currentPage() }}">
    <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button>
    <button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
    <span>dari {{ $items->lastPage() }}</span>
    <span style="margin-left:8px;">Data {{ $items->firstItem()??0 }} ke {{ $items->lastItem()??0 }} dari {{ $items->total() }}</span>
    <select class="pagi-perpage" style="margin-left:8px;"><option>20</option></select>
  </div>
  <a href="{{ route('admin.dosen.create') }}" class="btn btn-primary" style="white-space:nowrap;">
    <i class="fa-solid fa-user-plus"></i> Tambah Dosen
  </a>
</div>
<div class="card">
  <div class="table-wrap"><table>
    <thead><tr><th><input type="checkbox"></th><th>Nama <i class="fa-solid fa-sort" style="font-size:10px;cursor:pointer;"></i></th><th>Gelar Depan</th><th>Gelar Belakang</th><th>Kepakaran</th><th>Ditampilkan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
    <tr>
      <td><input type="checkbox"></td>
      <td><strong>{{ $item->nama }}</strong></td>
      <td style="font-size:12.5px;">{{ $item->gelar_depan ?? '-' }}</td>
      <td style="font-size:12.5px;">{{ $item->gelar_belakang ?? '-' }}</td>
      <td style="font-size:12.5px;color:var(--muted);max-width:200px;">{{ $item->bidang }}</td>
      <td><span style="color:{{ $item->ditampilkan ? '#16a34a':'#dc2626' }};font-weight:600;">{{ $item->ditampilkan ? 'Ya':'Tidak' }}</span></td>
      <td><div style="display:flex;gap:4px;">
        <a href="{{ route('kepakaran.show',$item->id) }}" class="tool-btn btn-xs" title="Detail"><i class="fa-solid fa-magnifying-glass"></i></a>
        <a href="{{ route('admin.dosen.edit',$item->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
        <form action="{{ route('admin.dosen.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--muted);">Belum ada data dosen. <a href="{{ route('admin.dosen.create') }}" style="color:var(--blue);">Tambah sekarang</a></td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
