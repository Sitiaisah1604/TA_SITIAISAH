@extends('layouts.app')
@section('title', $item->nama)
@section('content')
<div class="page-top">
  <h1 class="page-title">Detail Layanan</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span>
    <a href="{{ route('layanan') }}">Layanan</a><span>/</span>
    <span>{{ $item->nama }}</span>
  </div>
</div>
<div style="display:grid;grid-template-columns:1fr 300px;gap:22px;align-items:start;">
  <div>
    @if($item->gambar)
      <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->nama }}"
           style="width:100%;max-height:380px;object-fit:cover;border-radius:12px;margin-bottom:18px;border:1px solid var(--border);">
    @endif
    <div class="card">
      <div class="card-body">
        <h2 style="font-size:19px;font-weight:700;margin-bottom:10px;">{{ $item->nama }}</h2>
        <p style="font-size:13.5px;color:var(--muted);line-height:1.9;">{{ $item->deskripsi ?? $item->deskripsi_singkat }}</p>
        @if($item->sdg_list)
        <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border);">
          <div style="font-size:13px;font-weight:600;margin-bottom:10px;">Terutama mendukung pencapaian:</div>
          @foreach(explode(',', $item->sdg_list) as $s)
            <div style="font-size:13.5px;color:var(--muted);padding:4px 0;">{{ trim($s) }}</div>
          @endforeach
        </div>
        @endif
      </div>
    </div>
  </div>
  <div>
    <a href="{{ route('layanan') }}" class="btn btn-ghost" style="justify-content:center;width:100%;margin-bottom:10px;">
      <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <div class="card" style="background:linear-gradient(135deg,#1a56db,#1347b8);border:none;">
      <div class="card-body" style="color:#fff;text-align:center;padding:24px;">
        <i class="fa-solid fa-phone" style="font-size:28px;margin-bottom:10px;display:block;"></i>
        <div style="font-weight:600;margin-bottom:6px;">Hubungi Kami</div>
        <div style="font-size:12.5px;opacity:.85;">lppm@stt-nf.ac.id</div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('styles')<style>@media(max-width:800px){div[style*="grid-template-columns:1fr 300px"]{grid-template-columns:1fr !important;}}</style>@endpush
