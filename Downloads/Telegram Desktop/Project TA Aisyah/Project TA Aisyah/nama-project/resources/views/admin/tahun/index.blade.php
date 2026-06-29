@extends('layouts.app')
@section('title','Pilihan Tahun')
@section('content')
<div class="page-top">
  <h1 class="page-title">Pilihan Tahun</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Pilihan Tahun</span></div>
</div>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
  <div style="font-size:13.5px;color:var(--muted);">Total: <strong style="color:var(--text);">{{ $items->total() }}</strong> tahun</div>
  <a href="{{ route('admin.tahun.create') }}" class="btn btn-primary" style="white-space:nowrap;">
    <i class="fa-solid fa-plus"></i> Tambah Tahun
  </a>
</div>
<div class="card" style="max-width:400px;">
  <div class="table-wrap"><table>
    <thead><tr><th>ID</th><th>Tahun</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $item)
    <tr>
      <td style="color:var(--muted);">{{ $item->id }}</td>
      <td><strong style="font-size:15px;">{{ $item->tahun }}</strong></td>
      <td><div style="display:flex;gap:4px;">
        <a href="{{ route('admin.tahun.edit',$item->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
        <form action="{{ route('admin.tahun.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button></form>
      </div></td>
    </tr>
    @empty
    <tr><td colspan="3" style="text-align:center;padding:40px;color:var(--muted);">
      Belum ada tahun. <a href="{{ route('admin.tahun.create') }}" style="color:var(--blue);">Tambah sekarang</a>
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
