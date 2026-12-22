<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimulasiBackendGapTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_peserta_cannot_access_nib_or_sihalal_simulations(): void
    {
        $unverified = User::factory()->peserta()->unverified()->create();

        $this->actingAs($unverified)
            ->get(route('simulasi.nib.daftar'))
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($unverified)
            ->get(route('simulasi.sihalal.login'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_peserta_can_open_all_remaining_sihalal_simulation_and_reference_pages(): void
    {
        $peserta = User::factory()->peserta()->create();

        $routes = [
            'simulasi.sihalal.login',
            'simulasi.sihalal.verifikasi',
            'simulasi.sihalal.onboarding.asal',
            'simulasi.sihalal.onboarding.nib',
            'simulasi.sihalal.onboarding.data',
            'simulasi.sihalal.dashboard',
            'daftar_kbli',
            'katalog_bahan',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($peserta)
                ->get(route($routeName))
                ->assertOk();
        }
    }

    public function test_admin_roles_cannot_access_sihalal_or_nib_simulation_pages(): void
    {
        $adminPelatihan = User::factory()->adminPelatihan()->create();
        $adminKeuangan = User::factory()->adminKeuangan()->create();

        foreach ([$adminPelatihan, $adminKeuangan] as $admin) {
            $this->actingAs($admin)
                ->get(route('simulasi.sihalal.dashboard'))
                ->assertRedirect(route('dashboard'));

            $this->actingAs($admin)
                ->get(route('simulasi.nib.dashboard'))
                ->assertRedirect(route('dashboard'));
        }
    }
}
