<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('portofolios', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->date('tanggal')->nullable();
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->string('sdg_terkait')->nullable();
            $table->string('mitra')->nullable();
            $table->string('kategori_mitra')->nullable();
            $table->year('tahun')->nullable();
            $table->string('mahasiswa')->nullable();
            $table->string('dosen')->nullable();
            $table->enum('status',['Dicek','Tampil','Batal'])->default('Dicek');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portofolios');
    }
};
