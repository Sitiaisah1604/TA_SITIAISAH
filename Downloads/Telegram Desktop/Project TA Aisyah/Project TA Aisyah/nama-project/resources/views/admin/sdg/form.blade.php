@extends('layouts.app')
@section('title', isset($item) ? 'Edit SDG' : 'Tambah SDG')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} SDG</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><a href="{{ route('admin.sdg.index') }}">Daftar SDG</a>
    <span>/</span><span>{{ isset($item) ? 'Edit' : 'Tambah' }}</span>
  </div>
</div>
<div style="max-width:500px;">
<div class="card">
  <div class="card-head">
    <h3><i class="fa-solid fa-leaf" style="color:var(--orange);margin-right:8px;"></i>Form SDG</h3>
  </div>
  <div class="card-body">
    @if($errors->any())
    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> {{ $errors->first() }}</div>
    @endif
    <form action="{{ isset($item) ? route('admin.sdg.update',$item->id) : route('admin.sdg.store') }}"
          method="POST">
      @csrf
      @if(isset($item)) @method('PUT') @endif

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Nomor SDG <span style="color:#dc2626;">*</span></label>
          <input type="text" name="nomor" class="form-control" maxlength="4"
                 value="{{ old('nomor', $item->nomor ?? '') }}"
                 placeholder="cth: 01" required>
        </div>
        <div class="form-group">
          <label class="form-label">Warna (Hex)</label>
          <div style="display:flex;gap:8px;align-items:center;">
            <input type="color" name="warna_picker" id="colorPicker"
                   value="{{ old('warna', $item->warna ?? '#1a56db') }}"
                   style="width:44px;height:38px;border:1px solid var(--border);border-radius:6px;cursor:pointer;padding:2px;"
                   oninput="document.getElementById('warnaInput').value=this.value">
            <input type="text" name="warna" id="warnaInput" class="form-control"
                   value="{{ old('warna', $item->warna ?? '#1a56db') }}"
                   placeholder="#E5243B" maxlength="10"
                   oninput="document.getElementById('colorPicker').value=this.value">
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Nama SDG <span style="color:#dc2626;">*</span></label>
        <input type="text" name="nama" class="form-control"
               value="{{ old('nama', $item->nama ?? '') }}"
               placeholder="cth: Tidak Adanya Kemiskinan" required>
      </div>

      @if(isset($item))
      <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--surface2);border-radius:8px;margin-bottom:16px;">
        <div style="width:44px;height:44px;border-radius:10px;background:{{ $item->warna ?? '#ccc' }};display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;">
          {{ $item->nomor }}
        </div>
        <div>
          <div style="font-weight:600;font-size:13.5px;">Preview</div>
          <div style="font-size:12.5px;color:var(--muted);">{{ $item->nama }}</div>
        </div>
      </div>
      @endif

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> Simpan
        </button>
        <a href="{{ route('admin.sdg.index') }}" class="btn btn-ghost">
          <i class="fa-solid fa-arrow-left"></i> Batal
        </a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
