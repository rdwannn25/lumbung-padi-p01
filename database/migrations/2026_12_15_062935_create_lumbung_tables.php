<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gudangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_gudang', 20)->unique();
            $table->string('nama_gudang', 100);
            $table->string('lokasi', 150);
            $table->string('penanggung_jawab', 100);
            $table->decimal('batas_minimum', 10, 2)->default(50);
            $table->decimal('stok_awal', 10, 2)->default(0);
            $table->decimal('stok_saat_ini', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('jenis_beras', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jenis', 20)->unique();
            $table->string('nama_jenis', 100);
            $table->enum('kualitas', ['Medium', 'Premium', 'Cadangan Pemerintah'])->default('Medium');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('transaksi_beras', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->date('tanggal_transaksi');
            $table->foreignId('gudang_id')->constrained('gudangs')->onDelete('restrict');
            $table->foreignId('jenis_beras_id')->constrained('jenis_beras')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->enum('jenis_transaksi', ['masuk', 'keluar']);
            $table->decimal('jumlah_kg', 10, 2);
            $table->string('pihak_terkait', 120);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_beras');
        Schema::dropIfExists('jenis_beras');
        Schema::dropIfExists('gudangs');
    }
};
