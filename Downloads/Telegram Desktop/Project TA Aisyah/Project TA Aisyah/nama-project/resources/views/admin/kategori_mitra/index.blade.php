@extends('layouts.app')
@section('title','Kategori Mitra')
@section('content')
<div class="page-top">
  <h1 class="page-title">Kategori Mitra</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Kategori Mitra</span></div>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
  <div class="pagi" style="margin:0;flex:1;">
    <span>Data {{ $items->firstItem()??0 }} ke {{ $items->lastItem()??0 }} dari {{ $items->total() }}</span>
  </div>
  <a href="{{ route('admin.kategori-mitra.create') }}" class="btn btn-primary" style="white-space:nowrap;">
    <i class="fa-solid fa-plus"></i> Tambah Kategori
  </a>
</div>
<div class="card" style="max-width:520px;">
  <div class="table-wrap"><table>
    <thead><tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
    <tr>
      <td style="color:var(--muted);">{{ $item->id }}</td>
      <td><strong>{{ $item->nama }}</strong></td>
      <td><div style="display:flex;gap:4px;">
        <a href="{{ route('admin.kategori-mitra.edit',$item->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
        <form action="{{ route('admin.kategori-mitra.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="3" style="text-align:center;padding:40px;color:var(--muted);">
      Belum ada kategori mitra.
      <a href="{{ route('admin.kategori-mitra.create') }}" style="color:var(--blue);">Tambah sekarang</a>
    </td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
