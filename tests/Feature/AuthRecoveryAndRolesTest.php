<?php

namespace Tests\Feature;

use App\Models\KeuanganTagihan;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthRecoveryAndRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_and_complete_password_reset(): void
    {
        Notification::fake();
        $user = User::factory()->peserta()->create(['email' => 'peserta@example.test']);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);

        $token = Password::createToken($user);
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_user_can_update_own_profile_and_change_password_with_current_password(): void
    {
        $user = User::factory()->peserta()->create(['password' => 'old-password-123']);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'nama.baru@example.test',
            'alamat' => 'Bandung',
            'no_telp' => '081234567890',
            'pendidikan_terakhir' => 'S1',
            'pekerjaan' => 'Pendamping',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'nama.baru@example.test',
            'email_verified_at' => null,
        ]);

        $this->put(route('profile.password.update'), [
            'current_password' => 'old-password-123',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_successful_login_records_last_login_timestamp(): void
    {
        $user = User::factory()->peserta()->create([
            'email' => 'last-login@example.test',
            'password' => 'password123',
        ]);

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_admin_roles_only_open_their_assigned_sections_and_super_admin_can_manage_users(): void
    {
        $trainingAdmin = User::factory()->adminPelatihan()->create();
        $financeAdmin = User::factory()->adminKeuangan()->create();
        $superAdmin = User::factory()->admin()->create();

        $this->actingAs($trainingAdmin)->get(route('jadwal'))->assertOk();
        $this->get(route('keuangan.index'))->assertRedirect(route('dashboard'));
        $this->get(route('admin.pengguna.index'))->assertRedirect(route('dashboard'));

        $this->actingAs($financeAdmin)->get(route('keuangan.index'))->assertOk();
        $this->get(route('jadwal'))->assertRedirect(route('dashboard'));

        $this->actingAs($superAdmin)->get(route('jadwal'))->assertOk();
        $this->get(route('keuangan.index'))->assertOk();
        $this->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Nama pengguna')
            ->assertSee('Terakhir login');
    }

    public function test_super_admin_cannot_assign_a_second_super_admin(): void
    {
        $superAdmin = User::factory()->admin()->create();
        $participant = User::factory()->peserta()->create();

        $this->actingAs($superAdmin)->put(route('admin.pengguna.update', $participant), [
            'name' => $participant->name,
            'email' => $participant->email,
            'role' => User::ROLE_SUPER_ADMIN,
        ])->assertSessionHasErrors('role');

        $this->assertSame(User::ROLE_PESERTA, $participant->fresh()->role);
    }

    public function test_super_admin_can_update_account_and_send_password_reset_link(): void
    {
        Notification::fake();
        $superAdmin = User::factory()->admin()->create();
        $participant = User::factory()->peserta()->create(['email' => 'old@example.test']);

        $this->actingAs($superAdmin)->put(route('admin.pengguna.update', $participant), [
            'name' => 'Nama Diperbarui',
            'email' => 'recovery@example.test',
            'no_telp' => '081234567890',
            'role' => User::ROLE_ADMIN_PELATIHAN,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $participant->id,
            'name' => 'Nama Diperbarui',
            'email' => 'recovery@example.test',
            'role' => User::ROLE_ADMIN_PELATIHAN,
            'email_verified_at' => null,
        ]);

        $this->post(route('admin.pengguna.password-reset', $participant))
            ->assertRedirect();

        Notification::assertSentTo($participant->fresh(), ResetPassword::class);
    }

    public function test_super_admin_cannot_delete_themselves_or_the_last_super_admin(): void
    {
        $superAdmin = User::factory()->admin()->create();
        $participant = User::factory()->peserta()->create();

        $this->actingAs($superAdmin)->delete(route('admin.pengguna.destroy', $superAdmin))
            ->assertSessionHasErrors('user');
        $this->delete(route('admin.pengguna.destroy', $participant))
            ->assertRedirect();

        $this->assertModelExists($superAdmin->fresh());
        $this->assertModelMissing($participant);
    }

    public function test_finance_dashboard_uses_saved_invoice_records(): void
    {
        $financeAdmin = User::factory()->adminKeuangan()->create();
        KeuanganTagihan::create([
            'nomor_invoice' => 'INV-TEST-1',
            'tanggal_invoice' => '2026-12-01',
            'nama_pu' => 'Usaha Uji',
            'nama_pendamping' => 'Pendamping Uji',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        $this->actingAs($financeAdmin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan keuangan');

        $this->get(route('dashboard'))
            ->assertViewHas('financeSummary', fn (array $summary): bool => $summary['tagihan'] === 1 && $summary['pengajuan'] === 1);
    }

    public function test_database_seeder_creates_role_accounts_and_keuangan_records(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@lp3h.test', 'role' => User::ROLE_SUPER_ADMIN]);
        $this->assertDatabaseHas('users', ['email' => 'pelatihan@lp3h.test', 'role' => User::ROLE_ADMIN_PELATIHAN]);
        $this->assertDatabaseHas('users', ['email' => 'keuangan@lp3h.test', 'role' => User::ROLE_ADMIN_KEUANGAN]);
        $this->assertDatabaseHas('keuangan_tagihan', ['nomor_invoice' => '20260112699']);
    }
}
