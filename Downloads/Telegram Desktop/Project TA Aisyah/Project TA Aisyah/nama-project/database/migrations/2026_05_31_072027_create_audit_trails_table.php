<?php
/**
 * Jalankan: php artisan make:migration update_audit_trails_table
 * Lalu ganti isinya dengan ini, kemudian: php artisan migrate
 *
 * ATAU lebih mudah: php artisan migrate:fresh --seed
 * (ini akan reset semua tabel dan buat ulang dari awal)
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel lama dulu jika ada
        Schema::dropIfExists('audit_trails');

        Schema::create('audit_trails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();  // -1 = sistem, null = guest
            $table->string('action', 20);        // login, autologin, logout, C, U, D
            $table->string('script')->nullable(); // URL path
            $table->string('table_name')->nullable();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('field')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_trails');
    }
};
