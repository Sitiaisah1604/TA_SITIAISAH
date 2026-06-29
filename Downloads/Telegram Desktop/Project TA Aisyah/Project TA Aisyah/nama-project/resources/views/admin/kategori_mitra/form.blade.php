@extends('layouts.app')
@section('title', isset($item) ? 'Edit Kategori Mitra' : 'Tambah Kategori Mitra')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} Kategori Mitra</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><a href="{{ route('admin.kategori-mitra.index') }}">Kategori Mitra</a>
    <span>/</span><span>{{ isset($item) ? 'Edit' : 'Tambah' }}</span>
  </div>
</div>
<div style="max-width:480px;">
<div class="card">
  <div class="card-head">
    <h3><i class="fa-solid fa-tags" style="color:var(--orange);margin-right:8px;"></i>Form Kategori Mitra</h3>
  </div>
  <div class="card-body">
    @if($errors->any())
    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> {{ $errors->first() }}</div>
    @endif
    <form action="{{ isset($item) ? route('admin.kategori-mitra.update',$item->id) : route('admin.kategori-mitra.store') }}"
          method="POST">
      @csrf
      @if(isset($item)) @method('PUT') @endif
      <div class="form-group">
        <label class="form-label">Nama Kategori <span style="color:#dc2626;">*</span></label>
        <input type="text" name="nama" class="form-control"
               value="{{ old('nama', $item->nama ?? '') }}"
               placeholder="cth: Pemerintahan/Badan, Perusahaan/UMKM" required>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
        <a href="{{ route('admin.kategori-mitra.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Batal</a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
