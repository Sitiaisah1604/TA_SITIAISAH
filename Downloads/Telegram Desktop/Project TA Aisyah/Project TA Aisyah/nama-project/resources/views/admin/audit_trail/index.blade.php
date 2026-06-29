@extends('layouts.app')
@section('title','Audit Trail')
@section('content')
<div class="page-top">
  <h1 class="page-title">Audit Trail</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Audit Trail</span></div>
</div>

<div class="card">
  <div class="table-wrap"><table>
    <thead><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Tabel</th><th>ID Record</th><th>Detail</th></tr></thead>
    <tbody>
    @forelse($items as $item)
    <tr>
      <td style="white-space:nowrap;font-size:12.5px;">{{ $item->created_at->format('d/m/Y H:i:s') }}</td>
      <td>{{ $item->user->name ?? '-' }}</td>
      <td><span class="badge {{ $item->action=='create'?'badge-green':($item->action=='delete'?'badge-orange':'badge-blue') }}">{{ strtoupper($item->action) }}</span></td>
      <td><code style="font-size:12px;">{{ $item->table_name }}</code></td>
      <td>{{ $item->record_id }}</td>
      <td style="font-size:12px;color:var(--muted);max-width:300px;">{{ Str::limit($item->description,80) }}</td>
    </tr>
    @empty
    <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--muted);">Belum ada log aktivitas.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  <div class="pagi" style="margin:0;border:none;border-top:1px solid var(--border);">
    <span>Halaman</span><button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button><button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
    <input class="pagi-num" type="number" value="{{ $items->currentPage() }}">
    <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button><button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
    <span>dari {{ $items->lastPage() }}</span>
    <span style="margin-left:8px;">Data {{ $items->firstItem()??0 }} ke {{ $items->lastItem()??0 }} dari {{ $items->total() }}</span>
    <select class="pagi-perpage" style="margin-left:auto;"><option>20</option><option>50</option></select>
  </div>
</div>
@endsection
