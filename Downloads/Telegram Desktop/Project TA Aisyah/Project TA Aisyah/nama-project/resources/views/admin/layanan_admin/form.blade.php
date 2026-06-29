@extends('layouts.app')
@section('title', isset($item) ? 'Edit Layanan' : 'Tambah Layanan')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} Layanan</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><a href="{{ route('admin.layanan-admin.index') }}">Daftar Layanan</a>
    <span>/</span><span>{{ isset($item) ? 'Edit' : 'Tambah' }}</span>
  </div>
</div>
<div style="max-width:720px;">
<div class="card">
  <div class="card-head">
    <h3><i class="fa-solid fa-briefcase" style="color:var(--orange);margin-right:8px;"></i>Form Layanan</h3>
  </div>
  <div class="card-body">
    @if($errors->any())
    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i><ul style="margin:0;padding-left:18px;">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>
    @endif

    <form action="{{ isset($item) ? route('admin.layanan-admin.update',$item->id) : route('admin.layanan-admin.store') }}"
          method="POST" enctype="multipart/form-data">
      @csrf
      @if(isset($item)) @method('PUT') @endif

      <div class="form-group">
        <label class="form-label">Nama Lembaga/Layanan <span style="color:#dc2626;">*</span></label>
        <input type="text" name="nama" class="form-control"
               value="{{ old('nama', $item->nama ?? '') }}"
               placeholder="cth: Lembaga Pendidikan dan Pengembangan Profesi Terpadu (LP3T)" required>
      </div>

      <div class="form-group">
        <label class="form-label">Deskripsi Singkat</label>
        <textarea name="deskripsi_singkat" class="form-control" rows="2"
                  placeholder="Deskripsi singkat layanan...">{{ old('deskripsi_singkat', $item->deskripsi_singkat ?? '') }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Deskripsi Lengkap</label>
        <textarea name="deskripsi" class="form-control" rows="4"
                  placeholder="Deskripsi lengkap layanan...">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label">SDG yang Didukung</label>
        <textarea name="sdg_list" class="form-control" rows="5"
                  placeholder="Satu per baris, cth:&#10;SDG 04 Pendidikan Berkualitas&#10;SDG 05 Kesetaraan Gender">{{ old('sdg_list', $item->sdg_list ?? '') }}</textarea>
        <small style="color:var(--muted);font-size:12px;">Pisahkan dengan koma atau baris baru</small>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Foto/Gambar</label>
          <input type="file" name="gambar" class="form-control" accept="image/*">
          @if(isset($item) && $item->gambar)
            <img src="{{ asset('storage/'.$item->gambar) }}"
                 style="width:100%;max-height:120px;object-fit:cover;border-radius:8px;margin-top:8px;border:1px solid var(--border);">
          @endif
        </div>
        <div class="form-group">
          <label class="form-label">Urutan Tampil</label>
          <input type="number" name="urutan" class="form-control" min="1"
                 value="{{ old('urutan', $item->urutan ?? 1) }}">
        </div>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> {{ isset($item) ? 'Simpan Perubahan' : 'Tambah Layanan' }}
        </button>
        <a href="{{ route('admin.layanan-admin.index') }}" class="btn btn-ghost">
          <i class="fa-solid fa-arrow-left"></i> Batal
        </a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
