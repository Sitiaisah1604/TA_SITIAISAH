@extends('layouts.app')
@section('title','Kepakaran Ahli (Admin)')
@section('content')
<div class="page-top">
  <h1 class="page-title">Kepakaran Ahli</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Kepakaran Ahli</span>
  </div>
</div>
<div class="toolbar">
  <button class="tool-btn"><i class="fa-solid fa-print"></i></button>
  <button class="tool-btn"><i class="fa-solid fa-file-excel"></i></button>
  <button class="tool-btn"><i class="fa-solid fa-file-word"></i></button>
  <div class="tool-sep"></div>
  <button class="tool-btn"><i class="fa-solid fa-filter"></i></button>
</div>
<div class="search-row">
  <input type="text" class="search-input" id="si" placeholder="Cari nama atau bidang...">
  <select class="search-sel"><option>Semua</option><option>Nama</option><option>Bidang</option></select>
  <button class="search-btn" onclick="doSearch()">Cari</button>
</div>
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
  <a href="{{ route('admin.kepakaran.create') }}" class="btn btn-primary" style="white-space:nowrap;">
    <i class="fa-solid fa-plus"></i> Tambah Kepakaran
  </a>
</div>
<div class="card">
  <div class="table-wrap">
    <table id="tblKepakaran">
      <thead>
        <tr>
          <th style="width:40px;"><input type="checkbox"></th>
          <th>Foto</th>
          <th>Nama <i class="fa-solid fa-sort" style="font-size:10px;cursor:pointer;"></i></th>
          <th>Gelar Depan</th>
          <th>Gelar Belakang</th>
          <th>Kepakaran</th>
          <th>Ditampilkan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
        <tr>
          <td><input type="checkbox"></td>
          <td>
            @if($item->foto)
              <img src="{{ asset('storage/'.$item->foto) }}"
                   style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--border);">
            @else
              <img src="https://ui-avatars.com/api/?name={{ urlencode($item->nama) }}&size=42&background=e8f0fe&color=1a56db&font-size=0.4"
                   style="width:42px;height:42px;border-radius:50%;border:2px solid var(--border);">
            @endif
          </td>
          <td><strong>{{ $item->nama }}</strong></td>
          <td style="font-size:12.5px;color:var(--muted);">{{ $item->gelar_depan ?? '-' }}</td>
          <td style="font-size:12.5px;color:var(--muted);">{{ $item->gelar_belakang ?? '-' }}</td>
          <td style="font-size:12.5px;color:var(--muted);max-width:200px;">{{ $item->bidang }}</td>
          <td>
            <span style="color:{{ $item->ditampilkan ? '#16a34a':'#dc2626' }};font-weight:600;">
              {{ $item->ditampilkan ? 'Ya':'Tidak' }}
            </span>
          </td>
          <td>
            <div style="display:flex;gap:4px;">
              <a href="{{ route('kepakaran.show',$item->id) }}" class="tool-btn btn-xs" title="Detail">
                <i class="fa-solid fa-magnifying-glass"></i>
              </a>
              <a href="{{ route('admin.kepakaran.edit',$item->id) }}" class="tool-btn btn-xs" title="Edit">
                <i class="fa-solid fa-pen"></i>
              </a>
              <form action="{{ route('admin.kepakaran.destroy',$item->id) }}" method="POST"
                    onsubmit="return confirm('Hapus kepakaran ini?')">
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
          <td colspan="8" style="text-align:center;padding:48px;color:var(--muted);">
            <i class="fa-solid fa-user-graduate" style="font-size:36px;opacity:.3;display:block;margin-bottom:10px;"></i>
            Belum ada data kepakaran.<br><br>
            <a href="{{ route('admin.kepakaran.create') }}" class="btn btn-primary btn-sm">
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
  const q=document.getElementById('si').value.toLowerCase();
  document.querySelectorAll('#tblKepakaran tbody tr').forEach(r=>{
    r.style.display=r.textContent.toLowerCase().includes(q)?'':'none';
  });
}
document.getElementById('si').addEventListener('keyup',e=>{if(e.key==='Enter')doSearch();});
</script>
@endpush
