<?php
// FILE: database/migrations/2026_05_05_033708_create_kegiatans_table.php
// Ganti isi migration yang lama dengan ini untuk kolom yang lebih lengkap

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->date('tanggal');
            $table->text('deskripsi');
            $table->string('gambar')->nullable();         // path foto kegiatan
            $table->string('kategori')->nullable();       // mis: "Teknologi", "Sosial"
            $table->string('sdg_terkait')->nullable();    // mis: "SDG 03, SDG 17"
            $table->string('mitra')->nullable();          // nama mitra terkait
            $table->enum('status', ['aktif','selesai','draft'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
