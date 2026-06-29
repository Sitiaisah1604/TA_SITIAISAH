<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Portofolio PkM') — STT NF</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
/* ===== VARIABLES ===== */
:root {
  --blue:#1a56db; --blue2:#1347b8; --blue-lt:#e8f0fe;
  --orange:#f97316; --orange2:#ea580c; --orange-lt:#fff3e8;
  --white:#ffffff; --bg:#f8f9fc;
  --surface:#ffffff; --surface2:#f1f5f9;
  --border:#e2e8f0; --text:#1e293b; --muted:#64748b; --light:#94a3b8;
  --nav-h:58px;
  --shadow:0 1px 3px rgba(0,0,0,.08);
  --shadow-md:0 4px 16px rgba(0,0,0,.1);
}
html.dark {
  --white:#1e2130; --bg:#151821; --surface:#1e2130; --surface2:#252a3a;
  --border:#2d3348; --text:#e2e8f0; --muted:#94a3b8; --light:#64748b;
  --shadow:0 1px 3px rgba(0,0,0,.3); --shadow-md:0 4px 16px rgba(0,0,0,.4);
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;font-size:14px;background:var(--bg);color:var(--text);transition:background .2s,color .2s;}

/* ===== NAVBAR ===== */
.navbar{background:var(--white);border-bottom:2px solid var(--orange);height:var(--nav-h);display:flex;align-items:center;justify-content:space-between;padding:0 24px;position:sticky;top:0;z-index:999;box-shadow:var(--shadow);}
.nav-brand{display:flex;align-items:center;gap:10px;text-decoration:none;}
.nav-brand img{width:36px;height:36px;object-fit:contain;}
.nav-brand-text .name{font-size:13px;font-weight:700;color:var(--blue);line-height:1.2;}
.nav-brand-text .sub{font-size:10px;color:var(--muted);}
.nav-center{display:flex;align-items:center;gap:2px;}
.nav-link{padding:8px 14px;text-decoration:none;color:var(--muted);font-size:13.5px;font-weight:500;border-radius:6px;transition:.15s;position:relative;}
.nav-link:hover{background:var(--surface2);color:var(--blue);}
.nav-link.active{color:var(--blue);font-weight:600;}
.nav-link.active::after{content:'';position:absolute;bottom:-10px;left:14px;right:14px;height:2px;background:var(--blue);border-radius:2px;}

/* Dropdown */
.dd{position:relative;}
.dd-toggle{cursor:pointer;display:flex;align-items:center;gap:5px;}
.dd-menu{display:none;position:absolute;top:calc(100% + 10px);left:0;min-width:210px;background:var(--white);border:1px solid var(--border);border-top:2px solid var(--blue);border-radius:0 0 10px 10px;box-shadow:var(--shadow-md);padding:6px;z-index:1000;}
.dd:hover .dd-menu,.dd.open .dd-menu{display:block;}
.dd-item{display:flex;align-items:center;gap:9px;padding:8px 12px;color:var(--text);font-size:13px;text-decoration:none;border-radius:6px;transition:.15s;}
.dd-item:hover{background:var(--blue-lt);color:var(--blue);}
.dd-item i{width:15px;color:var(--light);font-size:12px;}
.dd-sep{border-top:1px solid var(--border);margin:4px 0;}

.nav-right{display:flex;align-items:center;gap:8px;}
.dark-btn{width:34px;height:34px;border-radius:7px;border:1px solid var(--border);background:var(--surface2);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:14px;transition:.15s;}
.dark-btn:hover{background:var(--border);}
.user-dd{position:relative;}
.user-chip{display:flex;align-items:center;gap:7px;padding:4px 12px 4px 4px;background:var(--surface2);border:1px solid var(--border);border-radius:999px;cursor:pointer;font-size:13px;font-weight:500;color:var(--text);transition:.15s;}
.user-chip:hover{background:var(--border);}
.user-av{width:27px;height:27px;border-radius:50%;background:var(--orange);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;}
.btn-login{padding:7px 15px;background:transparent;border:1.5px solid var(--blue);color:var(--blue);border-radius:7px;font-size:13px;font-weight:500;text-decoration:none;transition:.15s;}
.btn-login:hover{background:var(--blue-lt);}
.btn-reg{padding:7px 15px;background:var(--blue);border:1.5px solid var(--blue);color:#fff;border-radius:7px;font-size:13px;font-weight:500;text-decoration:none;transition:.15s;}
.btn-reg:hover{background:var(--blue2);}

/* ===== WRAP ===== */
.page-wrap{max-width:1300px;margin:0 auto;padding:26px 24px;}

/* ===== PAGE TOP ===== */
.page-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;}
.page-title{font-size:22px;font-weight:700;color:var(--text);}
.breadcrumb{display:flex;align-items:center;gap:5px;font-size:12.5px;color:var(--muted);}
.breadcrumb a{color:var(--muted);text-decoration:none;}
.breadcrumb a:hover{color:var(--blue);}

/* ===== TOOLBAR ===== */
.toolbar{display:flex;align-items:center;gap:6px;margin-bottom:14px;flex-wrap:wrap;}
.tool-btn{width:32px;height:32px;border:1px solid var(--border);background:var(--white);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--muted);cursor:pointer;font-size:12.5px;text-decoration:none;transition:.15s;}
.tool-btn:hover{background:var(--surface2);color:var(--blue);}
.tool-sep{width:1px;height:24px;background:var(--border);margin:0 2px;}

/* ===== SEARCH BAR ===== */
.search-row{display:flex;align-items:center;gap:8px;margin-bottom:14px;}
.search-input{padding:8px 12px;border:1px solid var(--border);border-right:none;border-radius:6px 0 0 6px;background:var(--white);color:var(--text);font-size:13.5px;font-family:inherit;outline:none;flex:1;max-width:280px;}
.search-input:focus{border-color:var(--blue);}
.search-sel{padding:8px 10px;border:1px solid var(--border);border-right:none;background:var(--white);color:var(--text);font-size:13px;font-family:inherit;outline:none;cursor:pointer;}
.search-btn{padding:8px 16px;background:var(--blue);color:#fff;border:none;border-radius:0 6px 6px 0;font-size:13px;font-family:inherit;cursor:pointer;font-weight:500;}
.search-btn:hover{background:var(--blue2);}

/* ===== PAGINATION BAR ===== */
.pagi{display:flex;align-items:center;gap:7px;padding:9px 14px;background:var(--white);border:1px solid var(--border);border-radius:8px;margin-bottom:14px;font-size:13px;color:var(--muted);flex-wrap:wrap;}
.pagi-btn{width:26px;height:26px;border:1px solid var(--border);background:var(--surface2);border-radius:5px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:11px;color:var(--muted);}
.pagi-btn:hover{background:var(--border);}
.pagi-num{width:44px;padding:3px 7px;border:1px solid var(--border);border-radius:5px;background:var(--white);color:var(--text);font-size:13px;text-align:center;font-family:inherit;}
.pagi-perpage{padding:3px 8px;border:1px solid var(--border);border-radius:5px;background:var(--white);color:var(--text);font-size:13px;font-family:inherit;cursor:pointer;}

/* ===== STAT CARDS ===== */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
.stat-card{border-radius:12px;padding:18px 20px;display:flex;align-items:center;gap:14px;color:#fff;position:relative;overflow:hidden;}
.stat-card::after{content:'';position:absolute;right:-18px;top:-18px;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.1);}
.stat-icon{width:50px;height:50px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:21px;flex-shrink:0;}
.stat-num{font-size:30px;font-weight:700;line-height:1;}
.stat-label{font-size:12px;opacity:.9;margin-top:2px;}
.sc-blue{background:linear-gradient(135deg,#6366f1,#818cf8);}
.sc-green{background:linear-gradient(135deg,#10b981,#34d399);}
.sc-orange{background:linear-gradient(135deg,#f97316,#fb923c);}
.sc-teal{background:linear-gradient(135deg,#0891b2,#22d3ee);}

/* ===== CARDS GRID ===== */
.cards-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;}
.item-card{background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden;display:flex;flex-direction:column;transition:.2s;}
.item-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px);}
.item-card img{width:100%;height:195px;object-fit:cover;}
.item-card-body{padding:15px;flex:1;}
.item-card-body h3{font-size:15px;font-weight:600;margin-bottom:6px;line-height:1.4;}
.item-card-body p{font-size:12.5px;color:var(--muted);line-height:1.75;}
.item-card-foot{padding:10px 15px;border-top:1px solid var(--border);display:flex;align-items:center;gap:7px;background:var(--surface2);}
.sdg-tag{display:inline-block;padding:2px 9px;border-radius:20px;font-size:11px;font-weight:700;margin:2px 2px 0 0;}
.sdg-green{background:#dcfce7;color:#15803d;}
.sdg-yellow{background:#fef9c3;color:#854d0e;}

/* ===== MITRA STATS ===== */
.mitra-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px;}
.mitra-stat{border-radius:12px;padding:18px 20px;display:flex;align-items:center;gap:14px;color:#fff;}
.mitra-stat-icon{width:54px;height:54px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:23px;}
.ms-teal{background:linear-gradient(135deg,#0d9488,#14b8a6);}
.ms-orange{background:linear-gradient(135deg,#f97316,#fb923c);}
.ms-purple{background:linear-gradient(135deg,#7c3aed,#a78bfa);}
.ms-green{background:linear-gradient(135deg,#16a34a,#4ade80);}

/* ===== KEPAKARAN GRID ===== */
.kp-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;}
.kp-card{background:var(--white);border:1px solid var(--border);border-radius:10px;overflow:hidden;display:flex;flex-direction:column;transition:.2s;}
.kp-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px);}
.kp-card img{width:100%;height:155px;object-fit:cover;}
.kp-card-body{padding:10px 12px;flex:1;}
.kp-card-body h4{font-size:12.5px;font-weight:600;margin-bottom:3px;line-height:1.4;}
.kp-card-body p{font-size:11px;color:var(--muted);}
.kp-card-foot{padding:8px 10px;border-top:1px solid var(--border);display:flex;gap:5px;justify-content:center;background:var(--surface2);}

/* ===== TABLE ===== */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:13.5px;}
thead th{background:var(--surface2);padding:10px 14px;text-align:left;font-weight:600;font-size:11.5px;text-transform:uppercase;letter-spacing:.04em;color:var(--muted);border-bottom:1px solid var(--border);}
tbody td{padding:11px 14px;border-bottom:1px solid var(--border);vertical-align:middle;}
tbody tr:last-child td{border-bottom:none;}
tbody tr:hover td{background:var(--surface2);}

/* ===== CARD ===== */
.card{background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden;}
.card-head{padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-head h3{font-size:14.5px;font-weight:600;}
.card-body{padding:20px;}

/* ===== BUTTONS ===== */
.btn{display:inline-flex;align-items:center;gap:6px;padding:7px 15px;border-radius:7px;border:none;font-size:13.5px;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;transition:.15s;}
.btn-primary{background:var(--blue);color:#fff;} .btn-primary:hover{background:var(--blue2);}
.btn-orange{background:var(--orange);color:#fff;} .btn-orange:hover{background:var(--orange2);}
.btn-outline{background:transparent;color:var(--blue);border:1px solid var(--blue);} .btn-outline:hover{background:var(--blue-lt);}
.btn-ghost{background:var(--surface2);color:var(--text);border:1px solid var(--border);} .btn-ghost:hover{background:var(--border);}
.btn-danger{background:#fef2f2;color:#dc2626;border:1px solid #fecaca;} .btn-danger:hover{background:#fee2e2;}
.btn-sm{padding:5px 10px;font-size:12px;}
.btn-xs{padding:4px 8px;font-size:11.5px;}

/* ===== BADGE ===== */
.badge{display:inline-block;padding:2px 9px;border-radius:20px;font-size:11.5px;font-weight:600;}
.badge-blue{background:#dbeafe;color:#1d4ed8;}
.badge-orange{background:#fed7aa;color:#c2410c;}
.badge-green{background:#dcfce7;color:#15803d;}
.badge-gray{background:var(--surface2);color:var(--muted);}

/* ===== ALERT ===== */
.alert{padding:11px 16px;border-radius:8px;margin-bottom:16px;font-size:13.5px;display:flex;align-items:center;gap:9px;}
.alert-success{background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;}
.alert-danger{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;}

/* ===== FORM ===== */
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-group{margin-bottom:16px;}
.form-label{display:block;font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px;}
.form-label span{color:#dc2626;}
.form-control{width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:7px;background:var(--white);color:var(--text);font-size:13.5px;font-family:inherit;outline:none;transition:.15s;}
.form-control:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(26,86,219,.08);}
textarea.form-control{resize:vertical;line-height:1.7;}

/* ===== VIEW TOGGLE ===== */
.view-toggle{display:flex;gap:4px;margin-bottom:12px;}
.view-btn{width:30px;height:30px;border:1px solid var(--border);background:var(--white);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--muted);cursor:pointer;font-size:12.5px;transition:.15s;}
.view-btn.active,.view-btn:hover{background:var(--blue);color:#fff;border-color:var(--blue);}

/* ===== FOOTER ===== */
.site-footer{background:var(--white);border-top:1px solid var(--border);padding:13px 24px;text-align:center;font-size:12.5px;color:var(--muted);margin-top:40px;}
.site-footer a{color:var(--blue);text-decoration:none;}

/* ===== STATUS FILTER ===== */
.status-filter{display:flex;align-items:center;gap:16px;margin-bottom:14px;font-size:13.5px;}
.status-filter label{display:flex;align-items:center;gap:6px;cursor:pointer;}

/* ===== RESPONSIVE ===== */
@media(max-width:1100px){.kp-grid{grid-template-columns:repeat(4,1fr);}.stat-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:900px){.cards-grid{grid-template-columns:repeat(2,1fr);}.mitra-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:640px){.cards-grid{grid-template-columns:1fr;}.kp-grid{grid-template-columns:repeat(2,1fr);}.stat-grid{grid-template-columns:1fr 1fr;}.form-row{grid-template-columns:1fr;}.page-wrap{padding:14px 12px;}}
</style>
@stack('styles')
</head>
<body>

<nav class="navbar">
  <a href="{{ route('portofolio') }}" class="nav-brand">
    <img src="{{ asset('images/logo-stt.jpg') }}" 
     alt="STT NF"
     style="width:36px;height:36px;object-fit:contain;">
    <div class="nav-brand-text">
      <div class="name">STT NF</div>
      <div class="sub">Portofolio PkM</div>
    </div>
  </a>

  <div class="nav-center">
    <a href="{{ route('portofolio') }}" class="nav-link {{ request()->routeIs('portofolio*') ? 'active' : '' }}">Portofolio</a>
    <a href="{{ route('layanan') }}" class="nav-link {{ request()->routeIs('layanan*') ? 'active' : '' }}">Layanan</a>
    <a href="{{ route('mitra') }}" class="nav-link {{ request()->routeIs('mitra*') ? 'active' : '' }}">Mitra</a>
    <a href="{{ route('kepakaran') }}" class="nav-link {{ request()->routeIs('kepakaran*') ? 'active' : '' }}">Kepakaran</a>

    @auth
    <div class="dd">
      <div class="nav-link dd-toggle">Menu <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i></div>
      <div class="dd-menu">
        <a href="{{ route('admin.pengajuan.index') }}" class="dd-item"><i class="fa-solid fa-file-pen"></i> Pengajuan</a>
        <a href="{{ route('admin.akun.index') }}" class="dd-item"><i class="fa-solid fa-users"></i> Daftar Akun</a>
        <a href="{{ route('admin.dosen.index') }}" class="dd-item"><i class="fa-solid fa-chalkboard-user"></i> Daftar Dosen</a>
        <a href="{{ route('admin.layanan-admin.index') }}" class="dd-item"><i class="fa-solid fa-briefcase"></i> Daftar Layanan</a>
        <div class="dd-sep"></div>
        <a href="{{ route('admin.bidang-keilmuan.index') }}" class="dd-item"><i class="fa-solid fa-book-open"></i> Bidang Keilmuan</a>
        <a href="{{ route('admin.bidang-penerapan.index') }}" class="dd-item"><i class="fa-solid fa-flask"></i> Bidang Penerapan</a>
        <a href="{{ route('admin.sdg.index') }}" class="dd-item"><i class="fa-solid fa-leaf"></i> Daftar SDG</a>
        <a href="{{ route('admin.kategori-mitra.index') }}" class="dd-item"><i class="fa-solid fa-tags"></i> Kategori Mitra</a>
        <div class="dd-sep"></div>
        <a href="{{ route('admin.prodi.index') }}" class="dd-item"><i class="fa-solid fa-graduation-cap"></i> Pilihan Prodi</a>
        <a href="{{ route('admin.tahun.index') }}" class="dd-item"><i class="fa-solid fa-calendar"></i> Pilihan Tahun</a>
        <a href="{{ route('admin.audit-trail.index') }}" class="dd-item"><i class="fa-solid fa-clock-rotate-left"></i> Audit Trail</a>
      </div>
    </div>
    @endauth
  </div>

  <div class="nav-right">
    <button class="dark-btn" id="darkToggle" title="Gelap/Terang">
      <i class="fa-solid fa-moon" id="darkIcon"></i>
    </button>

    @auth
    <div class="user-dd dd">
      <div class="user-chip dd-toggle">
        <div class="user-av">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
        <span>{{ Str::limit(auth()->user()->name,14) }}</span>
        <i class="fa-solid fa-chevron-down" style="font-size:9px;color:var(--light);"></i>
      </div>
      <div class="dd-menu" style="right:0;left:auto;min-width:190px;">
        <div style="padding:8px 12px 7px;border-bottom:1px solid var(--border);margin-bottom:4px;">
          <div style="font-size:11.5px;color:var(--muted);">{{ auth()->user()->email }}</div>
        </div>
        <a href="{{ route('admin.profil') }}" class="dd-item"><i class="fa-solid fa-user"></i> Data Pribadi</a>
        <a href="{{ route('admin.ganti-password') }}" class="dd-item"><i class="fa-solid fa-key"></i> Ganti Kata Sandi</a>
        <div class="dd-sep"></div>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" style="all:unset;width:100%;">
            <span class="dd-item" style="color:#dc2626;cursor:pointer;"><i class="fa-solid fa-arrow-right-from-bracket" style="color:#dc2626;"></i> Keluar</span>
          </button>
        </form>
      </div>
    </div>
    @else
    <a href="{{ route('login') }}" class="btn-login">Masuk</a>
    <a href="{{ route('register') }}" class="btn-reg">Daftar</a>
    @endauth
  </div>
</nav>

<div class="page-wrap">
  @if(session('success'))
    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}</div>
  @endif
  @yield('content')
</div>

<footer class="site-footer">
  Sistem Informasi Portofolio Pengabdian Masyarakat dan Layanan Kepakaran -
  <a href="#">Sekolah Tinggi Teknologi Terpadu Nurul Fikri</a>
</footer>

<script>
// Dark mode
const html = document.documentElement;
const icon = document.getElementById('darkIcon');
if(localStorage.getItem('dark')==='1'){html.classList.add('dark');if(icon)icon.className='fa-solid fa-sun';}
document.getElementById('darkToggle')?.addEventListener('click',()=>{
  const dark = html.classList.toggle('dark');
  localStorage.setItem('dark', dark?'1':'0');
  if(icon)icon.className = dark?'fa-solid fa-sun':'fa-solid fa-moon';
});
// Dropdown toggle
document.querySelectorAll('.dd-toggle').forEach(btn=>{
  btn.addEventListener('click',e=>{
    e.stopPropagation();
    btn.closest('.dd').classList.toggle('open');
  });
});
document.addEventListener('click',()=>document.querySelectorAll('.dd.open').forEach(d=>d.classList.remove('open')));
</script>
@stack('scripts')
</body>
</html>
