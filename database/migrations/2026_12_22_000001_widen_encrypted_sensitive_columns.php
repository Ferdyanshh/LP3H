<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('alamat')->nullable()->change();
        });

        Schema::table('tugas', function (Blueprint $table) {
            $table->text('nomor_hp')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('alamat')->nullable()->change();
        });

        Schema::table('tugas', function (Blueprint $table) {
            $table->string('nomor_hp', 15)->nullable()->change();
        });
    }
};
