@extends('layouts.app')
@section('title', $item->nama)
@section('content')

<div class="page-top">
  <h1 class="page-title">Detail Kepakaran</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><a href="{{ route('kepakaran') }}">Kepakaran</a>
    <span>/</span><span>{{ $item->nama }}</span>
  </div>
</div>

<div style="display:grid;grid-template-columns:260px 1fr;gap:22px;align-items:start;max-width:920px;">

  {{-- FOTO --}}
  <div>
    @if($item->foto)
      <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->nama }}"
           style="width:100%;border-radius:14px;border:1px solid var(--border);object-fit:cover;">
    @else
      <img src="https://ui-avatars.com/api/?name={{ urlencode($item->nama) }}&size=260&background=e8f0fe&color=1a56db&font-size=0.33"
           style="width:100%;border-radius:14px;border:1px solid var(--border);">
    @endif
  </div>

  {{-- INFO --}}
  <div style="display:flex;flex-direction:column;gap:14px;">

    {{-- CARD PROFIL --}}
    <div class="card">
      <div class="card-body">

        {{-- Nama & Gelar --}}
        <h2 style="font-size:20px;font-weight:700;margin-bottom:4px;color:var(--text);">
          {{ ($item->gelar_depan ? $item->gelar_depan.' ' : '') }}{{ $item->nama }}{{ ($item->gelar_belakang ? ', '.$item->gelar_belakang : '') }}
        </h2>

        {{-- Bidang --}}
        <div style="color:var(--orange);font-weight:600;font-size:14px;margin-bottom:18px;">
          {{ $item->bidang }}
        </div>

        {{-- Info baris --}}
        @foreach([
          ['fa-graduation-cap','Prodi', $item->prodi ?? '-'],
          ['fa-envelope',      'Email', $item->email ?? '-'],
        ] as [$icon,$label,$val])
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
          <div style="width:34px;height:34px;border-radius:8px;background:var(--blue-lt);
                      display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fa-solid {{ $icon }}" style="color:var(--blue);font-size:13px;"></i>
          </div>
          <div>
            <div style="font-size:11px;color:var(--muted);">{{ $label }}</div>
            <div style="font-size:13.5px;font-weight:500;">{{ $val }}</div>
          </div>
        </div>
        @endforeach

        {{-- Judul TA dari field judul_ta (jika diisi manual) --}}
        @if($item->judul_ta)
        <div style="margin-top:14px;padding:14px;background:var(--orange-lt);border-radius:10px;
                    border-left:3px solid var(--orange);">
          <div style="font-size:11.5px;font-weight:600;color:var(--orange2);margin-bottom:6px;
                      text-transform:uppercase;letter-spacing:.05em;">
            <i class="fa-solid fa-file-lines" style="margin-right:6px;"></i>Judul TA (dari profil)
          </div>
          <p style="font-size:13.5px;color:var(--text);line-height:1.75;margin:0;">
            {{ $item->judul_ta }}
          </p>
        </div>
        @endif

        <div style="margin-top:16px;">
          <a href="{{ route('kepakaran') }}" class="btn btn-ghost">
            <i class="fa-solid fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>

    {{-- CARD DAFTAR JUDUL TA DARI PORTOFOLIO --}}
    <div class="card">
      <div class="card-head" style="background:linear-gradient(135deg,var(--blue),var(--blue2));border:none;">
        <h3 style="color:#fff;font-size:14px;">
          <i class="fa-solid fa-file-circle-check" style="margin-right:8px;"></i>
          Judul TA / Portofolio yang Dibimbing
        </h3>
        <span style="background:rgba(255,255,255,.2);color:#fff;font-size:12px;
                     padding:3px 10px;border-radius:20px;">
          {{ $portofolios->count() }} karya
        </span>
      </div>
      <div class="card-body" style="padding:0;">
        @forelse($portofolios as $i => $p)
        <div style="padding:14px 18px;{{ !$loop->last ? 'border-bottom:1px solid var(--border);' : '' }}
                    display:flex;align-items:flex-start;gap:14px;">

          {{-- Nomor --}}
          <div style="width:28px;height:28px;border-radius:50%;background:var(--blue-lt);
                      display:flex;align-items:center;justify-content:center;
                      font-size:12px;font-weight:700;color:var(--blue);flex-shrink:0;margin-top:2px;">
            {{ $i + 1 }}
          </div>

          <div style="flex:1;">
            {{-- Judul --}}
            <a href="{{ route('portofolio.show', $p->id) }}"
               style="font-size:14px;font-weight:600;color:var(--text);text-decoration:none;
                      line-height:1.5;display:block;">
              {{ $p->judul }}
            </a>

            {{-- Meta info --}}
            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:6px;">
              @if($p->mahasiswa)
              <span style="font-size:12px;color:var(--muted);">
                <i class="fa-solid fa-user" style="font-size:10px;margin-right:3px;"></i>
                {{ $p->mahasiswa }}
              </span>
              @endif
              @if($p->tahun)
              <span style="font-size:12px;color:var(--muted);">
                <i class="fa-solid fa-calendar" style="font-size:10px;margin-right:3px;"></i>
                {{ $p->tahun }}
              </span>
              @endif
              @if($p->mitra)
              <span style="font-size:12px;color:var(--muted);">
                <i class="fa-solid fa-handshake" style="font-size:10px;margin-right:3px;"></i>
                {{ $p->mitra }}
              </span>
              @endif
            </div>

            {{-- SDG tags --}}
            @if($p->sdg_terkait)
            <div style="display:flex;flex-wrap:wrap;gap:5px;margin-top:8px;">
              @foreach(explode(',', $p->sdg_terkait) as $s)
                <span class="sdg-tag sdg-green" style="font-size:11px;">{{ trim($s) }}</span>
              @endforeach
            </div>
            @endif
          </div>

          {{-- Link detail --}}
          <a href="{{ route('portofolio.show', $p->id) }}"
             class="btn btn-outline btn-xs" style="flex-shrink:0;margin-top:2px;">
            <i class="fa-solid fa-eye"></i>
          </a>
        </div>

        @empty
        {{-- Belum ada portofolio --}}
        <div style="padding:36px 20px;text-align:center;color:var(--muted);">
          <i class="fa-solid fa-folder-open"
             style="font-size:36px;opacity:.25;display:block;margin-bottom:12px;"></i>
          <strong style="font-size:14px;color:var(--text);">Belum ada judul TA</strong>
          <p style="font-size:13px;margin-top:6px;line-height:1.7;">
            Dosen ini belum memiliki portofolio yang ditampilkan.<br>
            Judul TA akan muncul otomatis saat portofolio ditambahkan.
          </p>
        </div>
        @endforelse
      </div>
    </div>

  </div>
</div>

@endsection
@push('styles')
<style>
@media(max-width:700px){
  div[style*="grid-template-columns:260px"]{grid-template-columns:1fr !important;}
}
</style>
@endpush
