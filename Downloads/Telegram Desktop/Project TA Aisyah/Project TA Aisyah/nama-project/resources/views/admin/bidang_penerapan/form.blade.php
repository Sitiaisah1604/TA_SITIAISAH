@extends('layouts.app')
@section('title', isset($item) ? 'Edit Bidang Penerapan' : 'Tambah Bidang Penerapan')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} Bidang Penerapan</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><a href="{{ route('admin.bidang-penerapan.index') }}">Bidang Penerapan</a>
    <span>/</span><span>{{ isset($item) ? 'Edit' : 'Tambah' }}</span>
  </div>
</div>
<div style="max-width:480px;">
<div class="card">
  <div class="card-head">
    <h3><i class="fa-solid fa-flask" style="color:var(--orange);margin-right:8px;"></i>Form Bidang Penerapan</h3>
  </div>
  <div class="card-body">
    @if($errors->any())
    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> {{ $errors->first() }}</div>
    @endif
    <form action="{{ isset($item) ? route('admin.bidang-penerapan.update',$item->id) : route('admin.bidang-penerapan.store') }}"
          method="POST">
      @csrf
      @if(isset($item)) @method('PUT') @endif
      <div class="form-group">
        <label class="form-label">Nama Bidang Penerapan <span style="color:#dc2626;">*</span></label>
        <input type="text" name="nama" class="form-control"
               value="{{ old('nama', $item->nama ?? '') }}"
               placeholder="cth: Kesehatan, Pendidikan, UMKM" required>
      </div>
      <div class="form-group">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="urutan" class="form-control" min="1"
               value="{{ old('urutan', $item->urutan ?? 1) }}">
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
        <a href="{{ route('admin.bidang-penerapan.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Batal</a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
