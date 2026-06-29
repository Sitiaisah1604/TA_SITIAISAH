@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')

<div class="page-top">
  <h1 class="page-title">Dashboard Admin</h1>
  <div class="breadcrumb">
    <a href="{{ route('beranda') }}"><i class="fa-solid fa-house"></i></a>
    <span class="sep">/</span><span>Dashboard</span>
  </div>
</div>

<div class="stat-grid">
  <div class="stat-card stat-blue">
    <div class="stat-icon"><i class="fa-solid fa-database"></i></div>
    <div><div class="stat-num">{{ $totalPortofolio }}</div><div class="stat-label">Portofolio</div></div>
  </div>
  <div class="stat-card stat-orange">
    <div class="stat-icon"><i class="fa-solid fa-briefcase"></i></div>
    <div><div class="stat-num">{{ $totalLayanan }}</div><div class="stat-label">Layanan</div></div>
  </div>
  <div class="stat-card stat-teal">
    <div class="stat-icon"><i class="fa-solid fa-handshake"></i></div>
    <div><div class="stat-num">{{ $totalMitra }}</div><div class="stat-label">Mitra</div></div>
  </div>
  <div class="stat-card stat-green">
    <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
    <div><div class="stat-num">{{ $totalKepakaran }}</div><div class="stat-label">Kepakaran Ahli</div></div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
  <div class="card">
    <div class="card-head"><h3>Menu Cepat</h3></div>
    <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
      <a href="{{ route('beranda') }}" class="btn btn-ghost" style="justify-content:flex-start;">
        <i class="fa-solid fa-database" style="color:var(--blue);"></i> Portofolio
      </a>
      <a href="{{ route('layanan') }}" class="btn btn-ghost" style="justify-content:flex-start;">
        <i class="fa-solid fa-briefcase" style="color:var(--orange);"></i> Layanan
      </a>
      <a href="{{ route('mitra') }}" class="btn btn-ghost" style="justify-content:flex-start;">
        <i class="fa-solid fa-handshake" style="color:#0d9488;"></i> Mitra
      </a>
      <a href="{{ route('kepakaran') }}" class="btn btn-ghost" style="justify-content:flex-start;">
        <i class="fa-solid fa-user-graduate" style="color:#7c3aed;"></i> Kepakaran
      </a>
      <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-ghost" style="justify-content:flex-start;">
        <i class="fa-solid fa-file-pen" style="color:#dc2626;"></i> Pengajuan
      </a>
      <a href="{{ route('admin.audit-trail') }}" class="btn btn-ghost" style="justify-content:flex-start;">
        <i class="fa-solid fa-clock-rotate-left" style="color:#64748b;"></i> Audit Trail
      </a>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><h3>Info Akun</h3></div>
    <div class="card-body">
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
        <div style="width:52px;height:52px;border-radius:50%;background:var(--orange);color:#fff;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;">
          {{ strtoupper(substr(auth()->user()->name,0,1)) }}
        </div>
        <div>
          <div style="font-weight:600;">{{ auth()->user()->name }}</div>
          <div style="font-size:12.5px;color:var(--text2);">{{ auth()->user()->email }}</div>
        </div>
      </div>
      <a href="{{ route('admin.profil') }}" class="btn btn-outline btn-sm">
        <i class="fa-solid fa-user-pen"></i> Edit Profil
      </a>
    </div>
  </div>
</div>

@endsection
