@extends('layouts.app')
@section('title','Pilihan Prodi')
@section('content')
<div class="page-top">
  <h1 class="page-title">Pilihan Prodi</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Pilihan Prodi</span></div>
</div>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
  <div style="font-size:13.5px;color:var(--muted);">Total: <strong style="color:var(--text);">{{ $items->total() }}</strong> program studi</div>
  <a href="{{ route('admin.prodi.create') }}" class="btn btn-primary" style="white-space:nowrap;">
    <i class="fa-solid fa-plus"></i> Tambah Prodi
  </a>
</div>
<div class="card" style="max-width:560px;">
  <div class="table-wrap"><table>
    <thead><tr><th>ID</th><th>Nama Prodi</th><th>Singkatan</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
    <tr>
      <td style="color:var(--muted);">{{ $item->id }}</td>
      <td><strong>{{ $item->nama }}</strong></td>
      <td><span class="badge badge-blue">{{ $item->singkatan ?? '-' }}</span></td>
      <td><div style="display:flex;gap:4px;">
        <a href="{{ route('admin.prodi.edit',$item->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
        <form action="{{ route('admin.prodi.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--muted);">
      Belum ada prodi. <a href="{{ route('admin.prodi.create') }}" style="color:var(--blue);">Tambah sekarang</a>
    </td></tr>
    @endforelse
    </tbody>
  </table></div>
  <div class="pagi" style="margin:0;border:none;border-top:1px solid var(--border);">
    <span>Data {{ $items->firstItem()??0 }} ke {{ $items->lastItem()??0 }} dari {{ $items->total() }}</span>
    <select class="pagi-perpage" style="margin-left:auto;"><option>20</option></select>
  </div>
</div>
@endsection
