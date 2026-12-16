<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->environment(['local', 'testing'])) {
            return;
        }

        DB::table('users')
            ->where('email', 'admin@lp3h.test')
            ->where('role', 'super_admin')
            ->update(['role' => 'peserta']);
    }

    public function down(): void
    {
        /**
         * Keep privilege changes explicit, even during rollback.
         */
    }
};
