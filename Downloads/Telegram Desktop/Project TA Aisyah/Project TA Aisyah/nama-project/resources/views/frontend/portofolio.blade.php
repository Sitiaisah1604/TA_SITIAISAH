@extends('layouts.app')
@section('title','Portofolio Kegiatan')
@section('content')

<div class="page-top">
  <h1 class="page-title">Portofolio Kegiatan</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><span>Portofolio Kegiatan</span>
  </div>
</div>

<p style="font-size:13.5px;color:var(--muted);line-height:1.9;margin-bottom:18px;">
  Sekolah Tinggi Teknologi Terpadu Nurul Fikri memberikan layanan profesional dan kepakaran
  serta melaksanakan kegiatan pengabdian kepada masyarakat yang terintegrasi dengan kegiatan
  pendidikan untuk memberikan solusi terhadap permasalahan di masyarakat dan mendukung
  pencapaian target SDG dengan melibatkan mahasiswa, dosen, dan mitra masyarakat.
</p>

{{-- STAT CARDS --}}
<div class="stat-grid">
  <div class="stat-card sc-blue">
    <div class="stat-icon"><i class="fa-solid fa-database"></i></div>
    <div><div class="stat-num">{{ $totalKegiatan }}</div><div class="stat-label">Total Kegiatan</div></div>
  </div>
  <div class="stat-card sc-green">
    <div class="stat-icon"><i class="fa-solid fa-tree"></i></div>
    <div><div class="stat-num">{{ $totalSdg }}</div><div class="stat-label">SDG Didukung</div></div>
  </div>
  <div class="stat-card sc-orange">
    <div class="stat-icon"><i class="fa-solid fa-users-between-lines"></i></div>
    <div><div class="stat-num">{{ $totalMitra }}</div><div class="stat-label">Jumlah Mitra</div></div>
  </div>
  <div class="stat-card sc-teal">
    <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
    <div><div class="stat-num">{{ $totalAhli }}</div><div class="stat-label">Jumlah Ahli</div></div>
  </div>
</div>

<div class="view-toggle">
  <button class="view-btn active" id="btnGrid" onclick="setView('grid')">
    <i class="fa-solid fa-table-cells-large"></i>
  </button>
  <button class="view-btn" id="btnList" onclick="setView('list')">
    <i class="fa-solid fa-list"></i>
  </button>
</div>

<div class="pagi">
  <span>Halaman</span>
  <button class="pagi-btn"><i class="fa-solid fa-angles-left"></i></button>
  <button class="pagi-btn"><i class="fa-solid fa-angle-left"></i></button>
  <input class="pagi-num" type="number" value="{{ $kegiatan->currentPage() }}">
  <button class="pagi-btn"><i class="fa-solid fa-angle-right"></i></button>
  <button class="pagi-btn"><i class="fa-solid fa-angles-right"></i></button>
  <span>dari {{ $kegiatan->lastPage() }}</span>
  <span style="margin-left:8px;">
    Data {{ $kegiatan->firstItem()??0 }} ke {{ $kegiatan->lastItem()??0 }} dari {{ $kegiatan->total() }}
  </span>
  <select class="pagi-perpage" style="margin-left:auto;"><option>20</option><option>40</option><option>60</option></select>
  @auth
  <a href="{{ route('admin.pengajuan.create') }}" class="pagi-btn"
     style="width:auto;padding:0 10px;text-decoration:none;" title="Tambah">
    <i class="fa-solid fa-plus"></i>
  </a>
  @endauth
</div>

@if($kegiatan->isEmpty())
<div class="card">
  <div class="card-body" style="text-align:center;padding:56px;color:var(--muted);">
    <i class="fa-solid fa-folder-open" style="font-size:44px;opacity:.3;display:block;margin-bottom:12px;"></i>
    <p>Belum ada data portofolio.</p>
  </div>
</div>
@else
<div class="cards-grid" id="cardWrap">
  @foreach($kegiatan as $item)
  <div class="item-card" style="cursor:pointer;"
       onclick="window.location='{{ route('portofolio.show', $item->id) }}'">

    {{-- GAMBAR --}}
    @if($item->gambar)
      <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->judul }}"
           style="width:100%;height:195px;object-fit:cover;"
           onerror="this.src='https://picsum.photos/500/280?{{ $item->id }}'">
    @else
      <img src="https://picsum.photos/500/280?{{ $item->id }}" alt="{{ $item->judul }}"
           style="width:100%;height:195px;object-fit:cover;">
    @endif

    <div class="item-card-body">
      <h3 style="font-size:14.5px;">{{ $item->judul }}</h3>

      @if($item->mahasiswa || $item->dosen)
      <p style="font-size:12px;color:var(--muted);margin-top:4px;">
        @if($item->mahasiswa)
          <i class="fa-solid fa-user" style="font-size:10px;"></i> {{ $item->mahasiswa }}&nbsp;&nbsp;
        @endif
        @if($item->dosen)
          <i class="fa-solid fa-chalkboard-user" style="font-size:10px;"></i> {{ Str::limit($item->dosen,30) }}
        @endif
      </p>
      @endif

      <p style="font-size:12.5px;color:var(--muted);margin-top:6px;line-height:1.7;">
        {{ Str::limit($item->deskripsi, 90) }}
      </p>

      {{-- SDG TAGS — WARNA DARI DB --}}
      @if($item->sdg_terkait)
      @php
        preg_match_all('/SDG\s*(\d+)/i', $item->sdg_terkait, $m);
        $nomorList = array_map(fn($n) => str_pad($n,2,'0',STR_PAD_LEFT), $m[1] ?? []);
        // Ambil maksimal 3 SDG untuk ditampilkan di card
        $displaySdg  = array_slice($nomorList, 0, 3);
        $extraCount  = count($nomorList) - count($displaySdg);
      @endphp
      <div style="display:flex;flex-wrap:wrap;gap:5px;margin-top:10px;">
        @foreach($displaySdg as $no)
          @php $sdg = $sdgColors[$no] ?? null; @endphp
          <div style="display:inline-flex;align-items:center;gap:5px;
                      padding:3px 9px 3px 4px;border-radius:20px;
                      background:{{ ($sdg['warna'] ?? '#64748b') }}22;
                      border:1.5px solid {{ $sdg['warna'] ?? '#64748b' }};">
            <div style="width:20px;height:20px;border-radius:5px;
                        background:{{ $sdg['warna'] ?? '#64748b' }};
                        display:flex;align-items:center;justify-content:center;
                        color:#fff;font-weight:700;font-size:9px;flex-shrink:0;">
              {{ $no }}
            </div>
            <span style="font-size:11px;font-weight:600;
                         color:{{ $sdg['warna'] ?? '#64748b' }};">
              SDG {{ $no }}
            </span>
          </div>
        @endforeach
        @if($extraCount > 0)
          <div style="display:inline-flex;align-items:center;padding:3px 9px;border-radius:20px;
                      background:var(--surface2);border:1.5px solid var(--border);
                      font-size:11px;font-weight:600;color:var(--muted);">
            +{{ $extraCount }} lainnya
          </div>
        @endif
      </div>
      @endif
    </div>

    <div class="item-card-foot" onclick="event.stopPropagation();">
      @auth
      <a href="{{ route('admin.pengajuan.edit', $item->id) }}"
         class="tool-btn btn-xs" title="Edit">
        <i class="fa-solid fa-pen"></i>
      </a>
      <form action="{{ route('admin.pengajuan.destroy', $item->id) }}" method="POST"
            onsubmit="return confirm('Hapus portofolio ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="tool-btn btn-xs" style="color:#dc2626;">
          <i class="fa-solid fa-trash"></i>
        </button>
      </form>
      @endauth
      <a href="{{ route('portofolio.show', $item->id) }}"
         class="btn btn-outline btn-xs" style="margin-left:auto;">
        <i class="fa-solid fa-eye"></i> Lihat Detail
      </a>
    </div>

  </div>
  @endforeach
</div>
@endif

@endsection
@push('scripts')
<script>
function setView(m){
  const c=document.getElementById('cardWrap');
  if(!c)return;
  c.style.gridTemplateColumns=m==='list'?'1fr':'';
  document.getElementById('btnGrid').classList.toggle('active',m==='grid');
  document.getElementById('btnList').classList.toggle('active',m==='list');
}
</script>
@endpush
