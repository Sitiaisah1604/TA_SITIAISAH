<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Frontend\PortofolioController;
use App\Http\Controllers\Frontend\LayananController;
use App\Http\Controllers\Frontend\MitraController;
use App\Http\Controllers\Frontend\KeparanController;
use App\Http\Controllers\Admin\AdminPortofolioController;
use App\Http\Controllers\Admin\AdminLayananController;
use App\Http\Controllers\Admin\AdminMitraController;
use App\Http\Controllers\Admin\AdminKeparanController;
use App\Http\Controllers\Admin\PengajuanController;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\LayananAdminController;
use App\Http\Controllers\Admin\BidangKeilmuanController;
use App\Http\Controllers\Admin\BidangPenerapanController;
use App\Http\Controllers\Admin\SdgController;
use App\Http\Controllers\Admin\KategoriMitraController;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\Admin\TahunController;
use App\Http\Controllers\Admin\AuditTrailController;

/* ── FRONTEND (publik) ── */
Route::get('/',                    [PortofolioController::class,'index'])->name('portofolio');
Route::get('/portofoliolist',      [PortofolioController::class,'index'])->name('portofolio.list');
Route::get('/portofoliolist/{id}', [PortofolioController::class,'show'])->name('portofolio.show');
Route::get('/layananlist',         [LayananController::class,'index'])->name('layanan');
Route::get('/layananlist/{id}',    [LayananController::class,'show'])->name('layanan.show');
Route::get('/mitralist',           [MitraController::class,'index'])->name('mitra');
Route::get('/mitralist/{id}',      [MitraController::class,'show'])->name('mitra.show');
Route::get('/kepakaranlist',       [KeparanController::class,'index'])->name('kepakaran');
Route::get('/kepakaranlist/{id}',  [KeparanController::class,'show'])->name('kepakaran.show');

/* ── AUTH ── */
Route::get('/login',    [LoginController::class,'showForm'])->name('login')->middleware('guest');
Route::post('/login',   [LoginController::class,'login'])->name('login.post');
Route::post('/logout',  [LoginController::class,'logout'])->name('logout');
Route::get('/register', [RegisterController::class,'showForm'])->name('register')->middleware('guest');
Route::post('/register',[RegisterController::class,'register'])->name('register.post');

/* ── ADMIN (wajib login) ── */
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('portofolio',      AdminPortofolioController::class);
    Route::resource('layanan',         AdminLayananController::class);
    Route::resource('mitra',           AdminMitraController::class);
    Route::resource('kepakaran',       AdminKeparanController::class);
    Route::resource('pengajuan',       PengajuanController::class);
    Route::resource('akun',            AkunController::class);
    Route::resource('dosen',           DosenController::class);
    Route::resource('layanan-admin',   LayananAdminController::class);
    Route::resource('bidang-keilmuan', BidangKeilmuanController::class);
    Route::resource('bidang-penerapan',BidangPenerapanController::class);
    Route::resource('sdg',             SdgController::class);
    Route::resource('kategori-mitra',  KategoriMitraController::class);
    Route::resource('prodi',           ProdiController::class);
    Route::resource('tahun',           TahunController::class);
    Route::get('audit-trail',          [AuditTrailController::class,'index'])->name('audit-trail.index');
    Route::get('profil',               [AkunController::class,'profil'])->name('profil');
    Route::put('profil',               [AkunController::class,'updateProfil'])->name('profil.update');
    Route::get('ganti-password',       [AkunController::class,'gantiPassword'])->name('ganti-password');
    Route::put('ganti-password',       [AkunController::class,'updatePassword'])->name('ganti-password.update');
});
