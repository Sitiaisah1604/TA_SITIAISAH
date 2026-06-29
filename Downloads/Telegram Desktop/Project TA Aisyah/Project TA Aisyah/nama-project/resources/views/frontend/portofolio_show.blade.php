@extends('layouts.app')
@section('title','Portofolio Kegiatan')

{{-- Path: resources/views/frontend/portofolio_show.blade.php --}}

@section('content')

@php
  // Ambil data SDG dari DB berdasarkan nomor di sdg_terkait
  $sdgData = collect();
  if (!empty($item->sdg_terkait)) {
      preg_match_all('/SDG\s*(\d+)/i', $item->sdg_terkait, $matches);
      if (!empty($matches[1])) {
          $nomorList = array_map(fn($n) => str_pad($n, 2, '0', STR_PAD_LEFT), $matches[1]);
          $sdgData   = \App\Models\Sdg::whereIn('nomor', $nomorList)->orderBy('nomor')->get();
      }
  }
@endphp

<style>
.detail-table {
    width: 100%;
    border-collapse: collapse;
}
.detail-table tr {
    border-bottom: 1px solid #ddd;
}
.detail-table td {
    padding: 12px 8px;
    vertical-align: top;
}
.label-col {
    width: 190px;
    font-weight: bold;
}
.value-col {
    line-height: 1.8;
}
.toolbar {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
}
.tool-btn {
    width: 38px;
    height: 38px;
    border: 1px solid #ddd;
    background: #fff;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: #333;
    cursor: pointer;
}
.tool-btn:hover { background: #f5f5f5; }
.ringkasan { text-align: justify; line-height: 1.9; }
.detail-img {
    width: 250px;
    border-radius: 6px;
    border: 1px solid #ddd;
}
</style>

<div style="display:flex;justify-content:space-between;margin-bottom:20px;">
    <h1>
        Portofolio Kegiatan
        <span style="font-size:18px;font-weight:normal;color:gray;">Tampilan</span>
    </h1>
    <div>
        <i class="fa-solid fa-house"></i>
        / Portofolio Kegiatan / Tampilan
    </div>
</div>



{{-- Detail Table --}}
<table class="detail-table">

    <tr>
        <td class="label-col">ID</td>
        <td class="value-col">{{ $item->id ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-col">Tahun Kegiatan</td>
        <td class="value-col">{{ $item->tahun ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-col">Dosen</td>
        <td class="value-col">{{ $item->dosen ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-col">Mahasiswa</td>
        <td class="value-col">{{ $item->mahasiswa ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-col">Judul</td>
        <td class="value-col">{{ $item->judul ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-col">Ringkasan</td>
        <td class="value-col ringkasan">{{ $item->deskripsi ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-col">Bidang Penerapan</td>
        <td class="value-col">{{ $item->bidang_penerapan ?? '-' }}</td>
    </tr>

    {{-- Mendukung SDG — dengan warna dari DB --}}
    <tr>
        <td class="label-col">Mendukung SDG</td>
        <td class="value-col">
            @if($sdgData->isNotEmpty())
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @foreach($sdgData as $sdg)
                    <div style="display:inline-flex;align-items:center;gap:7px;
                                padding:5px 12px 5px 6px;border-radius:20px;
                                background:{{ $sdg->warna ?? '#64748b' }}22;
                                border:1.5px solid {{ $sdg->warna ?? '#64748b' }};">
                        <div style="width:26px;height:26px;border-radius:6px;
                                    background:{{ $sdg->warna ?? '#64748b' }};
                                    display:flex;align-items:center;justify-content:center;
                                    color:#fff;font-weight:700;font-size:11px;flex-shrink:0;">
                            {{ $sdg->nomor }}
                        </div>
                        <span style="font-size:12.5px;font-weight:600;
                                     color:{{ $sdg->warna ?? '#64748b' }};">
                            {{ $sdg->nama }}
                        </span>
                    </div>
                    @endforeach
                </div>
            @elseif(!empty($item->sdg_terkait))
                {{-- Fallback teks biasa jika data warna tidak ada di DB --}}
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    @foreach(explode(',', $item->sdg_terkait) as $s)
                        <span style="background:#22c55e;color:#fff;padding:4px 10px;
                                     border-radius:999px;font-size:13px;display:inline-block;">
                            {{ trim($s) }}
                        </span>
                    @endforeach
                </div>
            @else
                -
            @endif
        </td>
    </tr>

    <tr>
        <td class="label-col">Nama Mitra</td>
        <td class="value-col">{{ $item->mitra ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-col">Kategori Mitra</td>
        <td class="value-col">{{ $item->kategori_mitra ?? '-' }}</td>
    </tr>

    <tr>
        <td class="label-col">URL / Link Terkait</td>
        <td class="value-col">
            @if(!empty($item->url))
                <a href="{{ $item->url }}" target="_blank" style="color:#2563eb;">
                    {{ $item->url }}
                </a>
            @else
                -
            @endif
        </td>
    </tr>

    <tr>
        <td class="label-col">Foto-Foto Karya</td>
        <td class="value-col">
            @if(!empty($item->foto_karya))
                <img src="{{ asset('storage/'.$item->foto_karya) }}"
                     alt="Foto Karya" class="detail-img">
            @else
                Tidak ada gambar
            @endif
        </td>
    </tr>

    <tr>
        <td class="label-col">Foto-Foto Kegiatan</td>
        <td class="value-col">
            @if(!empty($item->foto_kegiatan))
                <img src="{{ asset('storage/'.$item->foto_kegiatan) }}"
                     alt="Foto Kegiatan" class="detail-img">
            @else
                Tidak ada gambar
            @endif
        </td>
    </tr>

    <tr>
        <td class="label-col">Foto Unggulan</td>
        <td class="value-col">
            @if(!empty($item->gambar))
                <img src="{{ asset('storage/'.$item->gambar) }}"
                     alt="Foto Unggulan" class="detail-img">
            @else
                Tidak ada gambar
            @endif
        </td>
    </tr>

</table>

{{-- TOMBOL AKSI --}}
<div style="display:flex;gap:10px;margin-top:20px;">
  <a href="{{ route('portofolio') }}" class="btn btn-ghost">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
  </a>
  @auth
  <a href="{{ route('admin.pengajuan.edit', $item->id) }}" class="btn btn-primary">
    <i class="fa-solid fa-pen"></i> Edit Portofolio
  </a>
  @endauth
</div>

@endsection