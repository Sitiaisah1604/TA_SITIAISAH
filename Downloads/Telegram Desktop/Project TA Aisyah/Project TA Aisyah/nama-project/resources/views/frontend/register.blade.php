<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar — STT NF</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:#f8f9fc;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.card{background:#fff;border-radius:14px;padding:40px;width:100%;max-width:440px;box-shadow:0 4px 24px rgba(0,0,0,.08);}
.logo{display:flex;align-items:center;gap:10px;margin-bottom:24px;}
.logo img{width:42px;height:42px;object-fit:contain;}
.logo-txt .n{font-size:14px;font-weight:700;color:#1a56db;}
.logo-txt .s{font-size:11px;color:#64748b;}
h2{font-size:20px;font-weight:700;color:#1e293b;margin-bottom:4px;}
.sub{font-size:13px;color:#64748b;margin-bottom:22px;}
.fg{margin-bottom:15px;}
label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;}
.iw{position:relative;}
.iw i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#adb5bd;font-size:13px;}
input{width:100%;padding:9px 12px 9px 36px;border:1.5px solid #e2e8f0;border-radius:8px;background:#fff;color:#1e293b;font-size:13.5px;font-family:inherit;outline:none;transition:.15s;}
input:focus{border-color:#1a56db;box-shadow:0 0 0 3px rgba(26,86,219,.1);}
.btn-sub{width:100%;padding:11px;background:#1a56db;color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit;margin-top:6px;transition:.15s;}
.btn-sub:hover{background:#1347b8;}
.err{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:14px;}
.err ul{margin:0;padding-left:18px;}
.foot{text-align:center;margin-top:16px;font-size:13px;color:#64748b;}
.foot a{color:#1a56db;text-decoration:none;font-weight:500;}
.back{display:flex;align-items:center;justify-content:center;gap:5px;margin-top:12px;font-size:13px;color:#64748b;text-decoration:none;}
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <img src="{{ asset('images/logo-stt.jpg') }}" alt="STT NF" onerror="this.src='https://ui-avatars.com/api/?name=NF&background=1a56db&color=fff&size=42'">
    <div class="logo-txt"><div class="n">STT NF</div><div class="s">Portofolio PkM</div></div>
  </div>
  <h2>Buat Akun Baru</h2>
  <p class="sub">Isi data di bawah untuk mendaftar</p>

  @if($errors->any())
  <div class="err"><ul>@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>
  @endif

  <form action="{{ route('register.post') }}" method="POST">
    @csrf
    <div class="fg">
      <label>Nama Lengkap</label>
      <div class="iw"><i class="fa-solid fa-user"></i>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required>
      </div>
    </div>
    <div class="fg">
      <label>Email</label>
      <div class="iw"><i class="fa-regular fa-envelope"></i>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Anda" required>
      </div>
    </div>
    <div class="fg">
      <label>Password</label>
      <div class="iw"><i class="fa-solid fa-lock"></i>
        <input type="password" name="password" placeholder="Minimal 6 karakter" required>
      </div>
    </div>
    <div class="fg">
      <label>Konfirmasi Password</label>
      <div class="iw"><i class="fa-solid fa-lock"></i>
        <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
      </div>
    </div>
    <button type="submit" class="btn-sub">Daftar Sekarang</button>
  </form>
  <div class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
  <a href="{{ route('portofolio') }}" class="back"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda</a>
</div>
</body>
</html>
