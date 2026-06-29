@extends('layouts.app')
@section('title', isset($item) ? 'Edit Dosen' : 'Tambah Dosen')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} Dosen</h1>
</div>
<div style="max-width:640px;">
<div class="card">
  <div class="card-head"><h3>Form Dosen</h3></div>
  <div class="card-body">
    <form action="{{ isset($item) ? route('admin.dosen.update',$item->id) : route('admin.dosen.store') }}" method="POST" enctype="multipart/form-data">
      @csrf @if(isset($item)) @method('PUT') @endif
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Nama <span>*</span></label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama',$item->nama??'') }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Bidang Kepakaran <span>*</span></label>
          <input type="text" name="bidang" class="form-control" placeholder="cth: Software Engineering, AI" value="{{ old('bidang',$item->bidang??'') }}" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Gelar Depan</label>
          <input type="text" name="gelar_depan" class="form-control" placeholder="cth: Dr." value="{{ old('gelar_depan',$item->gelar_depan??'') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Gelar Belakang</label>
          <input type="text" name="gelar_belakang" class="form-control" placeholder="cth: S.T., M.T." value="{{ old('gelar_belakang',$item->gelar_belakang??'') }}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email',$item->email??'') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Prodi</label>
          <input type="text" name="prodi" class="form-control" value="{{ old('prodi',$item->prodi??'') }}">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Foto</label>
          <input type="file" name="foto" class="form-control" accept="image/*">
          @if(isset($item) && $item->foto)
            <img src="{{ asset('storage/'.$item->foto) }}" style="width:60px;height:60px;object-fit:cover;border-radius:50%;margin-top:8px;">
          @endif
        </div>
        <div class="form-group">
          <label class="form-label">Ditampilkan</label>
          <select name="ditampilkan" class="form-control">
            <option value="1" {{ old('ditampilkan',$item->ditampilkan??1)==1?'selected':'' }}>Ya</option>
            <option value="0" {{ old('ditampilkan',$item->ditampilkan??1)==0?'selected':'' }}>Tidak</option>
          </select>
        </div>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
        <a href="{{ route('admin.dosen.index') }}" class="btn btn-ghost">Batal</a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
