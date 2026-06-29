@extends('layouts.app')
@section('title','Layanan Kepakaran')
@section('content')
<div class="page-top">
  <h1 class="page-title">Layanan Kepakaran</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Layanan Kepakaran</span></div>
</div>

<div class="view-toggle">
  <button class="view-btn active" id="btnGrid" onclick="setView('grid')"><i class="fa-solid fa-table-cells-large"></i></button>
  <button class="view-btn" id="btnList" onclick="setView('list')"><i class="fa-solid fa-list"></i></button>
</div>
<div class="cards-grid" id="layWrap">
  @forelse($layanan as $item)
  <div class="item-card">
    @if($item->gambar)<img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->nama }}">
    @else<img src="https://picsum.photos/500/280?{{ $loop->index+20 }}" alt="{{ $item->nama }}">@endif
    <div class="item-card-body">
      <h3>{{ $item->nama }}</h3>
      <p style="margin-top:8px;">{{ $item->deskripsi_singkat }}</p>
      @if($item->sdg_list)
      <div style="margin-top:10px;font-size:12.5px;color:var(--muted);line-height:1.9;">
        <div style="font-weight:600;margin-bottom:4px;">Terutama mendukung pencapaian:</div>
        @foreach(explode(',',$item->sdg_list) as $s)<div>{{ trim($s) }}</div>@endforeach
      </div>
      @endif
    </div>
    <div class="item-card-foot">
      @auth
      <a href="{{ route('admin.layanan-admin.edit',$item->id) }}" class="tool-btn"><i class="fa-solid fa-pen"></i></a>
      <form action="{{ route('admin.layanan-admin.destroy',$item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
        <button type="submit" class="tool-btn" style="color:#dc2626;"><i class="fa-solid fa-trash"></i></button>
      </form>
      @endauth
    </div>
  </div>
  @empty
  <div class="card" style="grid-column:1/-1"><div class="card-body" style="text-align:center;padding:50px;color:var(--muted);">Belum ada data layanan.</div></div>
  @endforelse
</div>
@endsection
@push('scripts')
<script>function setView(m){const c=document.getElementById('layWrap');c.style.gridTemplateColumns=m==='list'?'1fr':'';document.getElementById('btnGrid').classList.toggle('active',m==='grid');document.getElementById('btnList').classList.toggle('active',m==='list');}</script>
@endpush
