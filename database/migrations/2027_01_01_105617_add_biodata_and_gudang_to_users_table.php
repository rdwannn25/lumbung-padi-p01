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
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'kode_petani')) {
                $table->string('kode_petani', 30)->nullable()->unique()->after('dusun');
            }

            if (! Schema::hasColumn('users', 'gudang_id')) {
                $table->foreignId('gudang_id')
                    ->nullable()
                    ->after('kode_petani')
                    ->constrained('gudangs')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('users', 'no_hp')) {
                $table->string('no_hp', 30)->nullable()->after('gudang_id');
            }

            if (! Schema::hasColumn('users', 'alamat')) {
                $table->string('alamat', 255)->nullable()->after('no_hp');
            }

            if (! Schema::hasColumn('users', 'luas_lahan')) {
                $table->decimal('luas_lahan', 8, 2)->nullable()->after('alamat');
            }

            if (! Schema::hasColumn('users', 'status_petani')) {
                $table->string('status_petani', 20)->default('Aktif')->index()->after('luas_lahan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'gudang_id')) {
                $table->dropForeign(['gudang_id']);
            }

            $columns = array_filter(
                ['kode_petani', 'gudang_id', 'no_hp', 'alamat', 'luas_lahan', 'status_petani'],
                fn (string $column): bool => Schema::hasColumn('users', $column)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
