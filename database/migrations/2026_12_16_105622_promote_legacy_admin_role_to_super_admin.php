<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'admin')->update(['role' => 'admin_pelatihan']);
        DB::table('users')->where('email', 'admin@lp3h.test')->update(['role' => 'super_admin']);
    }

    public function down(): void
    {
        DB::table('users')
            ->whereIn('role', ['super_admin', 'admin_pelatihan', 'admin_keuangan'])
            ->update(['role' => 'admin']);
    }
};
