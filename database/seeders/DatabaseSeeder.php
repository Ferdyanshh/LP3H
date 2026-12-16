<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        User::unguarded(function () {
            User::updateOrCreate(
                ['email' => 'admin@lp3h.test'],
                ['name' => 'Super Admin LP3H', 'password' => 'password', 'role' => User::ROLE_SUPER_ADMIN, 'email_verified_at' => now()]
            );

            User::updateOrCreate(
                ['email' => 'pelatihan@lp3h.test'],
                ['name' => 'Admin Pelatihan LP3H', 'password' => 'password', 'role' => User::ROLE_ADMIN_PELATIHAN, 'email_verified_at' => now()]
            );

            User::updateOrCreate(
                ['email' => 'keuangan@lp3h.test'],
                ['name' => 'Admin Keuangan LP3H', 'password' => 'password', 'role' => User::ROLE_ADMIN_KEUANGAN, 'email_verified_at' => now()]
            );

            User::updateOrCreate(
                ['email' => 'peserta@lp3h.test'],
                ['name' => 'Peserta Contoh', 'password' => 'password', 'role' => 'peserta', 'email_verified_at' => now()]
            );
        });

        $this->call([
            KeuanganTagihanSeeder::class,
        ]);
    }
}
