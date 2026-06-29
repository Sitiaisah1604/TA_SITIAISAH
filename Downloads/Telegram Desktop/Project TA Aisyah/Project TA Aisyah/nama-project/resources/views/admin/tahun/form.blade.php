@extends('layouts.app')
@section('title', isset($item) ? 'Edit Tahun' : 'Tambah Tahun')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} Pilihan Tahun</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><a href="{{ route('admin.tahun.index') }}">Pilihan Tahun</a>
    <span>/</span><span>{{ isset($item) ? 'Edit' : 'Tambah' }}</span>
  </div>
</div>
<div style="max-width:400px;">
<div class="card">
  <div class="card-head">
    <h3><i class="fa-solid fa-calendar" style="color:var(--orange);margin-right:8px;"></i>Form Tahun</h3>
  </div>
  <div class="card-body">
    @if($errors->any())
    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> {{ $errors->first() }}</div>
    @endif
    <form action="{{ isset($item) ? route('admin.tahun.update',$item->id) : route('admin.tahun.store') }}"
          method="POST">
      @csrf
      @if(isset($item)) @method('PUT') @endif
      <div class="form-group">
        <label class="form-label">Tahun <span style="color:#dc2626;">*</span></label>
        <input type="number" name="tahun" class="form-control" min="2000" max="2099"
               value="{{ old('tahun', $item->tahun ?? date('Y')) }}"
               placeholder="{{ date('Y') }}" required>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
        <a href="{{ route('admin.tahun.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Batal</a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
