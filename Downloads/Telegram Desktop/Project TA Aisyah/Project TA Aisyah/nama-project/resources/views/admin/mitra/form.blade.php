@extends('layouts.app')
@section('title', isset($item) ? 'Edit Kepakaran' : 'Tambah Kepakaran')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} Kepakaran</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><a href="{{ route('kepakaran') }}">Kepakaran</a>
    <span>/</span><span>{{ isset($item) ? 'Edit' : 'Tambah' }}</span>
  </div>
</div>
<div style="max-width:720px;">
<div class="card">
  <div class="card-head">
    <h3><i class="fa-solid fa-user-graduate" style="color:var(--orange);margin-right:8px;"></i>Form Kepakaran Ahli</h3>
  </div>
  <div class="card-body">
    @if($errors->any())
    <div class="alert alert-danger">
      <i class="fa-solid fa-circle-xmark"></i>
      <ul style="margin:0;padding-left:18px;">
        @foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach
      </ul>
    </div>
    @endif

    <form action="{{ isset($item) ? route('admin.kepakaran.update',$item->id) : route('admin.kepakaran.store') }}"
          method="POST" enctype="multipart/form-data">
      @csrf
      @if(isset($item)) @method('PUT') @endif

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Nama <span style="color:#dc2626;">*</span></label>
          <input type="text" name="nama" class="form-control"
                 value="{{ old('nama',$item->nama??'') }}" placeholder="Nama dosen/ahli" required>
        </div>
        <div class="form-group">
          <label class="form-label">Bidang Kepakaran <span style="color:#dc2626;">*</span></label>
          <input type="text" name="bidang" class="form-control"
                 value="{{ old('bidang',$item->bidang??'') }}"
                 placeholder="cth: Software Engineering, AI" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Gelar Depan</label>
          <input type="text" name="gelar_depan" class="form-control"
                 value="{{ old('gelar_depan',$item->gelar_depan??'') }}" placeholder="cth: Dr.">
        </div>
        <div class="form-group">
          <label class="form-label">Gelar Belakang</label>
          <input type="text" name="gelar_belakang" class="form-control"
                 value="{{ old('gelar_belakang',$item->gelar_belakang??'') }}" placeholder="cth: S.T., M.T.">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control"
                 value="{{ old('email',$item->email??'') }}" placeholder="email@stt-nf.ac.id">
        </div>
        <div class="form-group">
          <label class="form-label">Program Studi</label>
          <input type="text" name="prodi" class="form-control"
                 value="{{ old('prodi',$item->prodi??'') }}" placeholder="cth: Teknik Informatika">
        </div>
      </div>

      {{-- JUDUL TA --}}
      <div class="form-group">
        <label class="form-label">Judul TA / Penelitian Terkini</label>
        <textarea name="judul_ta" class="form-control" rows="3"
                  placeholder="Masukkan judul TA atau penelitian terkini dosen ini...">{{ old('judul_ta',$item->judul_ta??'') }}</textarea>
        <small style="color:var(--muted);font-size:11.5px;">
          Judul ini akan ditampilkan di halaman detail kepakaran dosen
        </small>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Foto</label>
          <input type="file" name="foto" class="form-control" accept="image/*">
          @if(isset($item) && $item->foto)
            <div style="margin-top:8px;display:flex;align-items:center;gap:10px;">
              <img src="{{ asset('storage/'.$item->foto) }}"
                   style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid var(--border);">
              <span style="font-size:12px;color:var(--muted);">Foto saat ini</span>
            </div>
          @endif
        </div>
        <div class="form-group">
          <label class="form-label">Ditampilkan di Publik</label>
          <select name="ditampilkan" class="form-control">
            <option value="1" {{ old('ditampilkan',$item->ditampilkan??1) == 1 ? 'selected':'' }}>Ya</option>
            <option value="0" {{ old('ditampilkan',$item->ditampilkan??1) == 0 ? 'selected':'' }}>Tidak</option>
          </select>
          <small style="color:var(--muted);font-size:11.5px;">
            Jika <strong>Tidak</strong>, dosen tidak muncul di dropdown form portofolio
          </small>
        </div>
      </div>

      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i>
          {{ isset($item) ? 'Simpan Perubahan' : 'Tambah Kepakaran' }}
        </button>
        <a href="{{ route('kepakaran') }}" class="btn btn-ghost">
          <i class="fa-solid fa-arrow-left"></i> Batal
        </a>
      </div>
    </form>
  </div>
</div>
</div>
@endsection
