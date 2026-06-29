<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('kepakarans')) return;
        Schema::table('kepakarans', function (Blueprint $table) {
            if (!Schema::hasColumn('kepakarans','judul_ta'))
                $table->text('judul_ta')->nullable()->after('prodi');
        });
    }
    public function down(): void {
        Schema::table('kepakarans', function (Blueprint $table) {
            if (Schema::hasColumn('kepakarans','judul_ta'))
                $table->dropColumn('judul_ta');
        });
    }
};
