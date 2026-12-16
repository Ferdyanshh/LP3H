<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('test_results', function (Blueprint $table) {
            $table->unsignedTinyInteger('pre_test_extra_attempts')->default(0);
            $table->unsignedTinyInteger('post_test_extra_attempts')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('test_results', function (Blueprint $table) {
            $table->dropColumn(['pre_test_extra_attempts', 'post_test_extra_attempts']);
        });
    }
};
