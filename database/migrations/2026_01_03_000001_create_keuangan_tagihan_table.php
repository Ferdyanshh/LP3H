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
        Schema::create('keuangan_tagihan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_invoice')->index();
            $table->date('tanggal_invoice');
            $table->string('nama_pu');
            $table->string('nama_pendamping');
            $table->decimal('total_tagihan', 14, 2)->default(175000);
            $table->enum('status_sihalal', ['Pengajuan', 'Terbayar'])->default('Pengajuan')->index();
            $table->enum('status_coe', ['Pengajuan', 'Terbayar'])->default('Pengajuan');
            $table->date('tanggal_masuk_lp3h')->nullable();
            $table->decimal('jumlah_masuk_lp3h', 14, 2)->default(22073);
            $table->unsignedInteger('jumlah_sh')->default(1);
            $table->unsignedSmallInteger('tahun')->index();
            $table->enum('status_fee_pendamping', ['Belum Ditransfer', 'Sudah Ditransfer'])->default('Belum Ditransfer')->index();
            $table->date('tanggal_transfer_pendamping')->nullable();
            $table->decimal('nominal_fee_pendamping', 14, 2)->default(150000);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keuangan_tagihan');
    }
};
