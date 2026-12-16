<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('petani')->change();
            if (!Schema::hasColumn('users', 'kelompok_tani')) {
                $table->string('kelompok_tani')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'dusun')) {
                $table->string('dusun')->nullable()->after('kelompok_tani');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['kelompok_tani', 'dusun']);
        });
    }
};
