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
        Schema::table('jadwal', function (Blueprint $table) {
            $table->time('waktu')->nullable(false)->change();
        });

        Schema::table('keuangan_tagihan', function (Blueprint $table) {
            $table->decimal('total_tagihan', 14, 2)->nullable(false)->change();
            $table->decimal('jumlah_masuk_lp3h', 14, 2)->nullable(false)->change();
            $table->decimal('nominal_fee_pendamping', 14, 2)->nullable(false)->change();
            $table->unique(['nomor_invoice', 'nama_pu'], 'keuangan_tagihan_invoice_pu_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('keuangan_tagihan', function (Blueprint $table) {
            $table->dropUnique('keuangan_tagihan_invoice_pu_unique');
            $table->decimal('total_tagihan', 14, 2)->default(175000)->nullable(false)->change();
            $table->decimal('jumlah_masuk_lp3h', 14, 2)->default(22073)->nullable(false)->change();
            $table->decimal('nominal_fee_pendamping', 14, 2)->default(150000)->nullable(false)->change();
        });

        Schema::table('jadwal', function (Blueprint $table) {
            $table->string('waktu')->nullable(false)->change();
        });
    }
};
