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
        Schema::create('rice_withdrawal_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('request_code', 30)->unique();
            $table->foreignId('farmer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained('gudangs')->nullOnDelete();
            $table->foreignId('jenis_beras_id')->nullable()->constrained('jenis_beras')->nullOnDelete();
            $table->decimal('requested_kg', 10, 2);
            $table->string('notes', 255)->nullable();
            $table->string('status', 30)->default('Menunggu Persetujuan')->index();
            $table->foreignId('transaction_id')->nullable()->constrained('transaksi_beras')->nullOnDelete();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->string('decision_notes', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rice_withdrawal_requests');
    }
};
