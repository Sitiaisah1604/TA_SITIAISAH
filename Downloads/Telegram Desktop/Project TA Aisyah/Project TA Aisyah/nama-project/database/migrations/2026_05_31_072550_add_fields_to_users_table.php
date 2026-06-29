<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) return;

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role'))
                $table->string('role')->default('Default')->after('password');
            if (!Schema::hasColumn('users', 'nim'))
                $table->string('nim')->nullable()->after('role');
            if (!Schema::hasColumn('users', 'prodi'))
                $table->string('prodi')->nullable()->after('nim');
            if (!Schema::hasColumn('users', 'aktif'))
                $table->boolean('aktif')->default(true)->after('prodi');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('users')) return;
        Schema::table('users', function (Blueprint $table) {
            $cols = ['role','nim','prodi','aktif'];
            foreach ($cols as $c) {
                if (Schema::hasColumn('users', $c)) $table->dropColumn($c);
            }
        });
    }
};
