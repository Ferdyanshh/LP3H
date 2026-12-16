<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::unguarded(function () {
            User::firstOrCreate(
                ['email' => 'admin@lp3h.test'],
                ['name' => 'Super Admin LP3H', 'password' => 'password', 'role' => User::ROLE_SUPER_ADMIN]
            );

            User::firstOrCreate(
                ['email' => 'pelatihan@lp3h.test'],
                ['name' => 'Admin Pelatihan LP3H', 'password' => 'password', 'role' => User::ROLE_ADMIN_PELATIHAN]
            );

            User::firstOrCreate(
                ['email' => 'keuangan@lp3h.test'],
                ['name' => 'Admin Keuangan LP3H', 'password' => 'password', 'role' => User::ROLE_ADMIN_KEUANGAN]
            );

            User::firstOrCreate(
                ['email' => 'peserta@lp3h.test'],
                ['name' => 'Peserta Contoh', 'password' => 'password', 'role' => 'peserta']
            );
        });

        $this->call([
            KeuanganTagihanSeeder::class,
        ]);
    }
}
