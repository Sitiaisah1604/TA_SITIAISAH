@extends('layouts.app')
@section('title','Data Pribadi')
@section('content')
<div class="page-top">
  <h1 class="page-title">Data Pribadi</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Data Pribadi</span></div>
</div>
<div style="max-width:560px;">
<div class="card">
  <div class="card-head"><h3><i class="fa-solid fa-user" style="color:var(--orange);margin-right:8px;"></i>Edit Profil</h3></div>
  <div class="card-body">
    <form action="{{ route('admin.profil.update') }}" method="POST">
      @csrf @method('PUT')
      <div class="form-group"><label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
      </div>
      <div class="form-group"><label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
    </form>
  </div>
</div>
</div>
@endsection
