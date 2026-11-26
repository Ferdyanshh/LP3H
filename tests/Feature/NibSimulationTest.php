<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NibSimulationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_nib_simulation_to_login(): void
    {
        $response = $this->get(route('simulasi.nib.daftar'));
        $response->assertRedirect(route('login'));

        $response2 = $this->get(route('simulasi.nib.formulir'));
        $response2->assertRedirect(route('login'));
    }

    public function test_peserta_can_open_nib_simulation_pages(): void
    {
        $peserta = User::factory()->peserta()->create();

        // 1. Halaman Daftar
        $this->actingAs($peserta)
            ->get(route('simulasi.nib.daftar'))
            ->assertOk()
            ->assertSee('Pendaftaran Akun OSS')
            ->assertSee('Usaha Mikro dan Kecil (UMK)');

        // 2. Halaman Aktivasi
        $this->actingAs($peserta)
            ->get(route('simulasi.nib.aktivasi'))
            ->assertOk()
            ->assertSee('Aktivasi Akun Online Single Submission');

        // 3. Halaman Login
        $this->actingAs($peserta)
            ->get(route('simulasi.nib.login'))
            ->assertOk()
            ->assertSee('Masuk Hak Akses OSS');

        // 4. Halaman Dashboard
        $this->actingAs($peserta)
            ->get(route('simulasi.nib.dashboard'))
            ->assertOk()
            ->assertSee('PERIZINAN BERUSAHA')
            ->assertSee('Nomor Induk Berusaha (NIB)');

        // 5. Halaman Formulir
        $this->actingAs($peserta)
            ->get(route('simulasi.nib.formulir'))
            ->assertOk()
            ->assertSee('Data Identitas Pelaku Usaha')
            ->assertSee('Pemilihan KBLI 2020')
            ->assertSee('Pernyataan Mandiri');

        // 6. Halaman Terbit
        $this->actingAs($peserta)
            ->get(route('simulasi.nib.terbit'))
            ->assertOk()
            ->assertSee('NOMOR INDUK BERUSAHA')
            ->assertSee('Cetak NIB Resmi');
    }

    public function test_admin_is_redirected_from_nib_simulation_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->get(route('simulasi.nib.formulir'));

        $response->assertRedirect(route('dashboard'));
    }
}
