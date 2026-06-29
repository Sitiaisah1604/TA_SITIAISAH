@extends('layouts.app')
@section('title','Ganti Kata Sandi')
@section('content')
<div class="page-top">
  <h1 class="page-title">Ganti Kata Sandi</h1>
  <div class="breadcrumb"><a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a><span>/</span><span>Ganti Kata Sandi</span></div>
</div>
<div style="max-width:480px;">
<div class="card">
  <div class="card-head"><h3><i class="fa-solid fa-key" style="color:var(--orange);margin-right:8px;"></i>Ubah Password</h3></div>
  <div class="card-body">
    @if($errors->any())<div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i>{{ $errors->first() }}</div>@endif
    <form action="{{ route('admin.ganti-password.update') }}" method="POST">
      @csrf @method('PUT')
      <div class="form-group"><label class="form-label">Password Baru <span>*</span></label>
        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
      </div>
      <div class="form-group"><label class="form-label">Konfirmasi Password <span>*</span></label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Password</button>
    </form>
  </div>
</div>
</div>
@endsection
