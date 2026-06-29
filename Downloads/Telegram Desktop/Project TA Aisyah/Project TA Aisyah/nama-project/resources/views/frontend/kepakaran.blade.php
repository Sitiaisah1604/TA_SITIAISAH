@extends('layouts.app')
@section('title','Kepakaran Ahli')
@section('content')
<div class="page-top">
  <h1 class="page-title">Kepakaran Ahli</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Kepakaran Ahli</span></div>
</div>

<div class="search-row">
  <input type="text" class="search-input" placeholder="Cari" id="srchKp">
  <select class="search-sel"><option>Semua</option><option>Nama</option><option>Bidang</option></select>
  <button class="search-btn" onclick="filterKp()">Cari</button>
</div>
<div class="view-toggle">
  <button class="view-btn active" id="btnGrid" onclick="setView('grid')"><i class="fa-solid fa-table-cells-large"></i></button>
  <button class="view-btn" id="btnList" onclick="setView('list')"><i class="fa-solid fa-list"></i></button>
</div>
<div class="pagi">
  <span>Halaman</span>
  <button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button>
  <button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
  <input class="pagi-num" type="number" value="{{ $kepakaran->currentPage() }}">
  <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button>
  <button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
  <span>dari {{ $kepakaran->lastPage() }}</span>
  <span style="margin-left:8px;">Data {{ $kepakaran->firstItem()??0 }} ke {{ $kepakaran->lastItem()??0 }} dari {{ $kepakaran->total() }}</span>
  <select class="pagi-perpage" style="margin-left:auto;"><option>60</option><option>20</option><option>40</option></select>
  @auth<button class="pagi-btn" onclick="window.location='{{ route('admin.kepakaran.create') }}'"><i class="fa-solid fa-plus"></i></button>@endauth
</div>
<div class="kp-grid" id="kpWrap">
  @forelse($kepakaran as $k)
  <div class="kp-card" data-s="{{ strtolower($k->nama.' '.$k->bidang) }}">
    @if($k->foto)<img src="{{ asset('storage/'.$k->foto) }}" alt="{{ $k->nama }}">
    @else<img src="https://ui-avatars.com/api/?name={{ urlencode($k->nama) }}&size=200&background=e8f0fe&color=1a56db&font-size=0.33" alt="{{ $k->nama }}">@endif
    <div class="kp-card-body">
      <h4>{{ $k->gelar_depan ? $k->gelar_depan.' ' : '' }}{{ $k->nama }}{{ $k->gelar_belakang ? ', '.$k->gelar_belakang : '' }}</h4>
      <p>{{ $k->bidang }}</p>
    </div>
    <div class="kp-card-foot">
      @auth
      <button class="tool-btn btn-xs" title="Detail"><i class="fa-solid fa-magnifying-glass"></i></button>
      <a href="{{ route('admin.kepakaran.edit',$k->id) }}" class="tool-btn btn-xs"><i class="fa-solid fa-pen"></i></a>
      <form action="{{ route('admin.kepakaran.destroy',$k->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
        <button type="submit" class="tool-btn btn-xs" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button>
      </form>
      @endauth
      <a href="{{ route('kepakaran.show',$k->id) }}" class="btn btn-outline btn-xs">Portofolio</a>
    </div>
  </div>
  @empty
  <div class="card" style="grid-column:1/-1"><div class="card-body" style="text-align:center;padding:50px;color:var(--muted);">Belum ada data kepakaran.</div></div>
  @endforelse
</div>
@endsection
@push('scripts')
<script>
function filterKp(){const q=document.getElementById('srchKp').value.toLowerCase();document.querySelectorAll('#kpWrap .kp-card').forEach(c=>c.style.display=c.dataset.s.includes(q)?'':'none');}
function setView(m){const c=document.getElementById('kpWrap');c.style.gridTemplateColumns=m==='list'?'1fr':'';document.getElementById('btnGrid').classList.toggle('active',m==='grid');document.getElementById('btnList').classList.toggle('active',m==='list');}
document.getElementById('srchKp').addEventListener('keyup',e=>{if(e.key==='Enter')filterKp();});
</script>
@endpush
