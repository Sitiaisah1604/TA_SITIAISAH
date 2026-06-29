@extends('layouts.app')
@section('title', isset($item) ? 'Edit Portofolio' : 'Tambah Portofolio')
@section('content')

{{-- Path: resources/views/admin/portofolio/form.blade.php --}}

<div class="page-top">
  <h1 class="page-title">{{ isset($item) ? 'Edit' : 'Tambah' }} Portofolio</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><a href="{{ route('portofolio') }}">Portofolio</a>
    <span>/</span><span>{{ isset($item) ? 'Edit' : 'Tambah' }}</span>
  </div>
</div>

<div style="max-width:820px;">
<div class="card">
  <div class="card-head">
    <h3><i class="fa-solid fa-file-pen" style="color:var(--orange);margin-right:8px;"></i>Form Portofolio</h3>
  </div>
  <div class="card-body">

    @if($errors->any())
    <div class="alert alert-danger">
      <i class="fa-solid fa-circle-xmark"></i>
      <ul style="margin:0;padding-left:18px;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
    @endif

    <form action="{{ isset($item) ? route('admin.portofolio.update', $item->id) : route('admin.portofolio.store') }}"
          method="POST" enctype="multipart/form-data">
      @csrf
      @if(isset($item)) @method('PUT') @endif

      {{-- ── BAGIAN 1: INFO DASAR ── --}}
      <div style="font-size:12px;font-weight:600;color:var(--muted);text-transform:uppercase;
                  letter-spacing:.05em;margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid var(--border);">
        <i class="fa-solid fa-circle-info" style="margin-right:6px;"></i>Informasi Dasar
      </div>

      {{-- Judul & Tanggal --}}
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Judul <span style="color:#dc2626;">*</span></label>
          <input type="text" name="judul" class="form-control"
                 value="{{ old('judul', $item->judul ?? '') }}"
                 placeholder="Judul portofolio/TA" required>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control"
                 value="{{ old('tanggal', isset($item) ? optional($item->tanggal)->format('Y-m-d') : '') }}">
        </div>
      </div>

      {{-- Mahasiswa & Dosen --}}
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Mahasiswa</label>
          <input type="text" name="mahasiswa" class="form-control"
                 value="{{ old('mahasiswa', $item->mahasiswa ?? '') }}"
                 placeholder="Nama mahasiswa">
        </div>
        <div class="form-group">
          <label class="form-label">Dosen Pembimbing</label>
          <select name="dosen" class="form-control">
            <option value="">— Pilih Dosen —</option>
            @foreach($dosenList as $d)
              @php
                $namaLengkap = trim(($d->gelar_depan ? $d->gelar_depan.' ' : '') . $d->nama . ($d->gelar_belakang ? ', '.$d->gelar_belakang : ''));
              @endphp
              <option value="{{ $namaLengkap }}"
                {{ old('dosen', $item->dosen ?? '') == $namaLengkap ? 'selected' : '' }}>
                {{ $namaLengkap }}
              </option>
            @endforeach
          </select>
          <small style="color:var(--muted);font-size:11.5px;">Hanya dosen yang ditampilkan (Ya) yang muncul di sini</small>
        </div>
      </div>

      {{-- Mitra & Kategori Mitra --}}
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Nama Mitra</label>
          <input type="text" name="mitra" class="form-control"
                 value="{{ old('mitra', $item->mitra ?? '') }}"
                 placeholder="cth: BAZNAS Kota Depok"
                 list="mitraList">
          <datalist id="mitraList">
            @foreach(\App\Models\Mitra::orderBy('nama')->get() as $m)
              <option value="{{ $m->nama }}">
            @endforeach
          </datalist>
          <small style="color:var(--muted);font-size:11.5px;">Ketik nama baru atau pilih yang sudah ada</small>
        </div>
        <div class="form-group">
          <label class="form-label">Kategori Mitra</label>
          <select name="kategori_mitra" class="form-control">
            <option value="">— Pilih —</option>
            @foreach(['Pemerintahan/Badan','Perusahaan/UMKM','Yayasan/LSM','Sekolah/Pesantren'] as $k)
              <option value="{{ $k }}"
                {{ old('kategori_mitra', $item->kategori_mitra ?? '') == $k ? 'selected' : '' }}>
                {{ $k }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      {{-- Bidang Penerapan & Tahun --}}
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Bidang Penerapan</label>
          <select name="bidang_penerapan" class="form-control">
            <option value="">— Pilih Bidang —</option>
            @foreach($bidangPenerapan as $bp)
              <option value="{{ $bp->nama }}"
                {{ old('bidang_penerapan', $item->bidang_penerapan ?? '') == $bp->nama ? 'selected' : '' }}>
                {{ $bp->nama }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tahun</label>
          <input type="number" name="tahun" class="form-control" min="2000" max="2099"
                 value="{{ old('tahun', $item->tahun ?? date('Y')) }}">
        </div>
      </div>

      {{-- Status & URL --}}
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            @foreach(['Dicek','Tampil','Batal'] as $s)
              <option value="{{ $s }}"
                {{ old('status', $item->status ?? 'Dicek') == $s ? 'selected' : '' }}>
                {{ $s }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">
            <i class="fa-solid fa-link" style="font-size:11px;margin-right:4px;"></i>URL / Link Terkait
          </label>
          <input type="url" name="url" class="form-control"
                 value="{{ old('url', $item->url ?? '') }}"
                 placeholder="https://contoh.com/artikel">
          <small style="color:var(--muted);font-size:11.5px;">Link berita, laporan, atau artikel tentang kegiatan ini</small>
        </div>
      </div>

      {{-- ── BAGIAN 2: SDG ── --}}
      <div style="font-size:12px;font-weight:600;color:var(--muted);text-transform:uppercase;
                  letter-spacing:.05em;margin:18px 0 10px;padding-bottom:6px;border-bottom:1px solid var(--border);">
        <i class="fa-solid fa-earth-asia" style="margin-right:6px;"></i>SDG Terkait
      </div>
      <div class="form-group">
        <div style="background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:14px 16px;">
          <p style="font-size:12.5px;color:var(--muted);margin-bottom:12px;">
            Pilih satu atau lebih SDG yang relevan dengan portofolio ini:
          </p>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">
            @foreach($sdgList as $sdg)
            @php $isChecked = in_array($sdg->nomor, $selectedSdgNos ?? []); @endphp
            <label style="display:flex;align-items:center;gap:9px;cursor:pointer;padding:7px 10px;
                          border-radius:7px;border:1px solid var(--border);background:var(--white);transition:.15s;"
                   onmouseover="this.style.borderColor='{{ $sdg->warna ?? '#ccc' }}'"
                   onmouseout="this.style.borderColor='var(--border)'">
              <input type="checkbox" name="sdg_ids[]" value="{{ $sdg->id }}"
                     {{ $isChecked ? 'checked' : '' }}
                     style="width:15px;height:15px;cursor:pointer;accent-color:{{ $sdg->warna ?? '#1a56db' }}">
              <div style="width:22px;height:22px;border-radius:5px;background:{{ $sdg->warna ?? '#ccc' }};
                          display:flex;align-items:center;justify-content:center;color:#fff;
                          font-weight:700;font-size:10px;flex-shrink:0;">
                {{ $sdg->nomor }}
              </div>
              <span style="font-size:12px;line-height:1.3;">{{ $sdg->nama }}</span>
            </label>
            @endforeach
          </div>
        </div>
      </div>

      {{-- ── BAGIAN 3: DESKRIPSI ── --}}
      <div style="font-size:12px;font-weight:600;color:var(--muted);text-transform:uppercase;
                  letter-spacing:.05em;margin:18px 0 10px;padding-bottom:6px;border-bottom:1px solid var(--border);">
        <i class="fa-solid fa-align-left" style="margin-right:6px;"></i>Deskripsi
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi Kegiatan <span style="color:#dc2626;">*</span></label>
        <textarea name="deskripsi" class="form-control" rows="6" required
                  placeholder="Deskripsikan portofolio/kegiatan PkM secara lengkap...">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
      </div>

      {{-- ── BAGIAN 4: FOTO & MEDIA ── --}}
      <div style="font-size:12px;font-weight:600;color:var(--muted);text-transform:uppercase;
                  letter-spacing:.05em;margin:18px 0 10px;padding-bottom:6px;border-bottom:1px solid var(--border);">
        <i class="fa-solid fa-images" style="margin-right:6px;"></i>Foto & Media
      </div>

      {{-- Foto Unggulan --}}
      <div class="form-group">
        <label class="form-label">
          <i class="fa-solid fa-image" style="font-size:11px;margin-right:4px;"></i>Foto Unggulan (Cover)
        </label>
        <input type="file" name="gambar" class="form-control" accept="image/*">
        <small style="color:var(--muted);font-size:11.5px;">Foto utama yang tampil di daftar dan detail portofolio</small>
        @if(isset($item) && $item->gambar)
          <div style="margin-top:10px;">
            <img src="{{ asset('storage/'.$item->gambar) }}"
                 style="max-height:120px;border-radius:8px;border:1px solid var(--border);">
            <div style="font-size:12px;color:var(--muted);margin-top:4px;">Foto saat ini — kosongkan jika tidak ingin diganti</div>
          </div>
        @endif
      </div>

      {{-- Foto Karya --}}
      <div class="form-group">
        <label class="form-label">
          <i class="fa-solid fa-trophy" style="font-size:11px;margin-right:4px;"></i>Foto Karya / Hasil Produk
        </label>
        <input type="file" name="foto_karya" class="form-control" accept="image/*">
        <small style="color:var(--muted);font-size:11.5px;">Foto produk, aplikasi, atau karya yang dihasilkan dari kegiatan ini</small>
        @if(isset($item) && $item->foto_karya)
          <div style="margin-top:10px;">
            <img src="{{ asset('storage/'.$item->foto_karya) }}"
                 style="max-height:120px;border-radius:8px;border:1px solid var(--border);">
            <div style="font-size:12px;color:var(--muted);margin-top:4px;">Foto karya saat ini — kosongkan jika tidak ingin diganti</div>
          </div>
        @endif
      </div>

      {{-- Foto Kegiatan --}}
      <div class="form-group">
        <label class="form-label">
          <i class="fa-solid fa-camera" style="font-size:11px;margin-right:4px;"></i>Foto Dokumentasi Kegiatan
        </label>
        <input type="file" name="foto_kegiatan" class="form-control" accept="image/*">
        <small style="color:var(--muted);font-size:11.5px;">Foto saat kegiatan berlangsung (presentasi, pelatihan, serah terima, dll.)</small>
        @if(isset($item) && $item->foto_kegiatan)
          <div style="margin-top:10px;">
            <img src="{{ asset('storage/'.$item->foto_kegiatan) }}"
                 style="max-height:120px;border-radius:8px;border:1px solid var(--border);">
            <div style="font-size:12px;color:var(--muted);margin-top:4px;">Foto kegiatan saat ini — kosongkan jika tidak ingin diganti</div>
          </div>
        @endif
      </div>

      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i>
          {{ isset($item) ? 'Simpan Perubahan' : 'Tambah Portofolio' }}
        </button>
        <a href="{{ route('portofolio') }}" class="btn btn-ghost">
          <i class="fa-solid fa-arrow-left"></i> Batal
        </a>
      </div>
    </form>
  </div>
</div>
</div>

@endsection
@push('styles')
<style>
@media(max-width:700px){
  div[style*="grid-template-columns:repeat(3"]{grid-template-columns:1fr 1fr !important;}
}
</style>
@endpush