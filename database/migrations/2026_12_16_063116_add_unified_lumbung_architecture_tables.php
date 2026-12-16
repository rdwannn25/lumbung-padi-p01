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
        Schema::table('jenis_beras', function (Blueprint $table): void {
            if (! Schema::hasColumn('jenis_beras', 'default_yield_rate')) {
                $table->decimal('default_yield_rate', 5, 4)->default(0.6400)->after('kualitas');
            }
        });

        Schema::create('dusun_distributions', function (Blueprint $table): void {
            $table->id();
            $table->string('dusun_name', 120)->unique();
            $table->string('coordinator_name', 120);
            $table->unsignedInteger('kk_count')->default(0);
            $table->string('report_status', 40)->default('Proses Penyaluran');
            $table->timestamps();
        });

        Schema::create('grain_deposits', function (Blueprint $table): void {
            $table->id();
            $table->string('deposit_code', 30)->unique();
            $table->foreignId('farmer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained('gudangs')->nullOnDelete();
            $table->foreignId('jenis_beras_id')->constrained('jenis_beras')->restrictOnDelete();
            $table->date('deposit_date');
            $table->string('land_location_note', 200)->nullable();
            $table->decimal('estimated_gabah_kg', 10, 2);
            $table->decimal('actual_gabah_kg', 10, 2)->nullable();
            $table->decimal('rice_yield_kg', 10, 2)->nullable();
            $table->string('status', 30)->default('Menunggu Verifikasi')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('transaksi_beras', function (Blueprint $table): void {
            $table->string('transaction_type', 40)->default('IN_MILLING')->after('jenis_transaksi')->index();
            $table->foreignId('farmer_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->foreignId('dusun_id')->nullable()->after('farmer_id')->constrained('dusun_distributions')->nullOnDelete();
            $table->foreignId('grain_deposit_id')->nullable()->after('dusun_id')->constrained('grain_deposits')->nullOnDelete();
            $table->boolean('affects_warehouse_stock')->default(true)->after('jumlah_kg');
            $table->string('status', 30)->default('Selesai')->after('keterangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_beras', function (Blueprint $table): void {
            $table->dropForeign(['grain_deposit_id']);
            $table->dropForeign(['dusun_id']);
            $table->dropForeign(['farmer_id']);
            $table->dropColumn([
                'transaction_type',
                'farmer_id',
                'dusun_id',
                'grain_deposit_id',
                'affects_warehouse_stock',
                'status',
            ]);
        });

        Schema::dropIfExists('grain_deposits');
        Schema::dropIfExists('dusun_distributions');

        Schema::table('jenis_beras', function (Blueprint $table): void {
            if (Schema::hasColumn('jenis_beras', 'default_yield_rate')) {
                $table->dropColumn('default_yield_rate');
            }
        });
    }
};
