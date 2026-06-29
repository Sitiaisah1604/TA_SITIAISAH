@extends('layouts.app')
@section('title', isset($item) ? 'Edit Akun' : 'Tambah Akun')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} Akun</h1>
</div>
<div style="max-width:540px;">
<div class="card">
  <div class="card-head"><h3>Form Akun</h3></div>
  <div class="card-body">
    @if($errors->any())<div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i>{{ $errors->first() }}</div>@endif
    <form action="{{ isset($item) ? route('admin.akun.update',$item->id) : route('admin.akun.store') }}" method="POST">
      @csrf @if(isset($item)) @method('PUT') @endif
      <div class="form-group">
        <label class="form-label">Nama Lengkap <span>*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name',$item->name??'') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email <span>*</span></label>
        <input type="email" name="email" class="form-control" value="{{ old('email',$item->email??'') }}" required>
      </div>
      @if(!isset($item))
      <div class="form-group">
        <label class="form-label">Password <span>*</span></label>
        <input type="text" name="password" class="form-control" placeholder="Masukkan password (min 6 karakter)" required>
        <small style="color:var(--muted);font-size:12px;">Password akan terlihat agar mudah diingat</small>
      </div>
      @endif
      <div class="form-group">
        <label class="form-label">Peran</label>
        <select name="role" class="form-control">
          <option value="Default" {{ old('role',$item->role??'')=='Default'?'selected':'' }}>Default</option>
          <option value="Administrator" {{ old('role',$item->role??'')=='Administrator'?'selected':'' }}>Administrator</option>
        </select>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
        <a href="{{ route('admin.akun.index') }}" class="btn btn-ghost">Batal</a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
