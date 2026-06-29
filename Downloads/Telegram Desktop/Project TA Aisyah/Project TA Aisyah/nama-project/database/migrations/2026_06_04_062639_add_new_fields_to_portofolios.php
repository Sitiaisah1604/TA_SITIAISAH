<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan: php artisan migrate
     *
     * Letakkan file ini di: database/migrations/
     * Nama file: 2026_06_04_000000_add_new_fields_to_portofolios_table.php
     */
    public function up(): void
    {
        Schema::table('portofolios', function (Blueprint $table) {
            $table->string('url')->nullable()->after('gambar');
            $table->string('foto_karya')->nullable()->after('url');
            $table->string('foto_kegiatan')->nullable()->after('foto_karya');
            $table->string('bidang_penerapan')->nullable()->after('kategori_mitra');
        });
    }

    public function down(): void
    {
        Schema::table('portofolios', function (Blueprint $table) {
            $table->dropColumn(['url', 'foto_karya', 'foto_kegiatan', 'bidang_penerapan']);
        });
    }
};