<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — STT NF</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:#f8f9fc;min-height:100vh;display:flex;align-items:center;justify-content:center;}
.wrap{display:flex;width:100%;max-width:900px;min-height:520px;border-radius:16px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,.12);}
.left{flex:1;background:linear-gradient(150deg,#1a56db 0%,#1347b8 45%,#f97316 100%);padding:50px 40px;display:flex;flex-direction:column;justify-content:center;color:#fff;}
.left h1{font-size:26px;font-weight:700;margin-bottom:12px;line-height:1.3;}
.left p{font-size:13.5px;opacity:.88;line-height:1.85;margin-bottom:28px;}
.pill{display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:999px;padding:6px 14px;font-size:12.5px;margin:4px 4px 0 0;}
.right{width:400px;background:#fff;padding:48px 40px;display:flex;flex-direction:column;justify-content:center;}
.logo{display:flex;align-items:center;gap:10px;margin-bottom:28px;}
.logo img{width:44px;height:44px;object-fit:contain;}
.logo-txt .n{font-size:15px;font-weight:700;color:#1a56db;}
.logo-txt .s{font-size:11px;color:#64748b;}
h2{font-size:21px;font-weight:700;color:#1e293b;margin-bottom:4px;}
.sub{font-size:13px;color:#64748b;margin-bottom:26px;}
.fg{margin-bottom:16px;}
label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;}
.iw{position:relative;}
.iw i.ic{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#adb5bd;font-size:14px;}
input[type=email],input[type=password]{width:100%;padding:10px 12px 10px 37px;border:1.5px solid #e2e8f0;border-radius:8px;background:#fff;color:#1e293b;font-size:13.5px;font-family:inherit;outline:none;transition:.15s;}
input:focus{border-color:#1a56db;box-shadow:0 0 0 3px rgba(26,86,219,.1);}
.eye{position:absolute;right:11px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#adb5bd;font-size:13px;}
.btn-sub{width:100%;padding:11px;background:#1a56db;color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit;margin-top:4px;transition:.15s;}
.btn-sub:hover{background:#1347b8;}
.row{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;}
.row label{margin:0;font-weight:400;display:flex;align-items:center;gap:6px;cursor:pointer;}
.err{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:14px;display:flex;align-items:center;gap:8px;}
.foot{text-align:center;margin-top:18px;font-size:13px;color:#64748b;}
.foot a{color:#1a56db;text-decoration:none;font-weight:500;}
.back{display:flex;align-items:center;justify-content:center;gap:5px;margin-top:14px;font-size:13px;color:#64748b;text-decoration:none;}
.back:hover{color:#1a56db;}
@media(max-width:640px){.left{display:none;}.right{width:100%;border-radius:12px;}}
</style>
</head>
<body>
<div class="wrap">
  <div class="left">
    <h1>Sistem Informasi<br>Portofolio PkM</h1>
    <p>Kelola data kegiatan pengabdian masyarakat, layanan kepakaran, dan portofolio STT Nurul Fikri secara terpusat.</p>
    <div>
      <span class="pill"><i class="fa-solid fa-database"></i> Portofolio</span>
      <span class="pill"><i class="fa-solid fa-handshake"></i> Mitra</span>
      <span class="pill"><i class="fa-solid fa-user-graduate"></i> Kepakaran</span>
      <span class="pill"><i class="fa-solid fa-leaf"></i> SDG</span>
    </div>
  </div>
  <div class="right">
    <div class="logo">
      <img src="{{ asset('images/logo-stt.jpg') }}" alt="STT NF" onerror="this.src='https://ui-avatars.com/api/?name=NF&background=1a56db&color=fff&size=44'">
      <div class="logo-txt"><div class="n">STT NF</div><div class="s">Portofolio PkM</div></div>
    </div>
    <h2>Masuk ke Sistem</h2>
    <p class="sub">Gunakan akun yang telah terdaftar</p>

    @if($errors->any())
    <div class="err"><i class="fa-solid fa-circle-xmark"></i>{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
      @csrf
      <div class="fg">
        <label>Email</label>
        <div class="iw">
          <i class="fa-regular fa-envelope ic"></i>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="email@stt-nf.ac.id" required autofocus>
        </div>
      </div>
      <div class="fg">
        <label>Password</label>
        <div class="iw">
          <i class="fa-solid fa-lock ic"></i>
          <input type="password" name="password" id="pw" placeholder="Masukkan password" required>
          <button type="button" class="eye" onclick="togglePw()"><i class="fa-regular fa-eye" id="ei"></i></button>
        </div>
      </div>
      <div class="row">
        <label><input type="checkbox" name="remember"> Ingat saya</label>
      </div>
      <button type="submit" class="btn-sub">Masuk</button>
    </form>
    <div class="foot">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></div>
    <a href="{{ route('portofolio') }}" class="back"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda</a>
  </div>
</div>
<script>
function togglePw(){const p=document.getElementById('pw'),i=document.getElementById('ei');p.type=p.type==='password'?'text':'password';i.className=p.type==='text'?'fa-regular fa-eye-slash':'fa-regular fa-eye';}
</script>
</body>
</html>
