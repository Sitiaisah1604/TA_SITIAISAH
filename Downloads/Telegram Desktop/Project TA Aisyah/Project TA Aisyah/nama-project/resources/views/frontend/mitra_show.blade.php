@extends('layouts.app')
@section('title', $item->nama)
@section('content')
<div class="page-top">
  <h1 class="page-title">Detail Mitra</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span>
    <a href="{{ route('mitra') }}">Mitra</a><span>/</span>
    <span>{{ $item->nama }}</span>
  </div>
</div>
<div style="max-width:700px;">
<div class="card">
  <div class="card-head" style="background:linear-gradient(135deg,#1a56db,#1347b8);border:none;">
    <h3 style="color:#fff;">{{ $item->nama }}</h3>
    <span class="badge" style="background:rgba(255,255,255,.2);color:#fff;">{{ $item->kategori }}</span>
  </div>
  <div class="card-body">
    @if($item->logo)
      <img src="{{ asset('storage/'.$item->logo) }}" alt="{{ $item->nama }}" style="height:80px;object-fit:contain;margin-bottom:14px;display:block;">
    @endif
    <p style="font-size:13.5px;color:var(--muted);line-height:1.9;">{{ $item->deskripsi ?? 'Mitra kegiatan PkM STT Nurul Fikri.' }}</p>
    <div style="margin-top:18px;">
      <a href="{{ route('mitra') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>
  </div>
</div>
</div>
@endsection
