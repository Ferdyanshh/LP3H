<?php

namespace Tests\Feature;

use App\Models\KeuanganTagihan;
use App\Models\User;
use App\Notifications\PasswordResetOtpNotification;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthRecoveryAndRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_and_complete_password_reset_with_email_otp(): void
    {
        Notification::fake();
        $user = User::factory()->peserta()->create(['email' => 'peserta@example.test']);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        $code = null;
        Notification::assertSentOnDemand(PasswordResetOtpNotification::class, function ($notification, array $channels, $notifiable) use (&$code, $user): bool {
            $code = $notification->code;

            return $channels === ['mail'] && $notifiable->routeNotificationFor('mail') === $user->email;
        });

        $this->get(route('password.otp.form'))->assertOk()->assertSee('Verifikasi kode OTP');
        $this->from(route('password.otp.form'))->post(route('password.otp.reset'), [
            'code' => $code,
            'password' => 'New-secure-password-123',
            'password_confirmation' => 'New-secure-password-123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('New-secure-password-123', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_otps', ['email' => $user->email]);
    }

    public function test_password_reset_otp_is_not_sent_to_unknown_email(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'unknown@example.test'])
            ->assertRedirect(route('password.otp.form'))
            ->assertSessionHas('status');

        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_otps', 0);
    }

    public function test_password_reset_otp_expires_and_allows_only_five_attempts(): void
    {
        Notification::fake();
        $user = User::factory()->peserta()->create(['email' => 'attempts@example.test']);
        $this->post(route('password.email'), ['email' => $user->email])->assertRedirect(route('password.otp.form'));
        $code = null;
        Notification::assertSentOnDemand(PasswordResetOtpNotification::class, function ($notification) use (&$code): bool {
            $code = $notification->code;

            return true;
        });

        $invalidCode = $code === '000000' ? '000001' : '000000';
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('password.otp.form'))->post(route('password.otp.reset'), [
                'code' => $invalidCode,
                'password' => 'New-secure-password-123',
                'password_confirmation' => 'New-secure-password-123',
            ])->assertSessionHasErrors('code');
        }

        $this->from(route('password.otp.form'))->post(route('password.otp.reset'), [
            'code' => $code,
            'password' => 'New-secure-password-123',
            'password_confirmation' => 'New-secure-password-123',
        ])->assertSessionHasErrors('code');

        $this->assertDatabaseHas('password_reset_otps', ['email' => $user->email]);
    }

    public function test_password_reset_otp_cannot_be_used_after_ten_minutes(): void
    {
        Notification::fake();
        $user = User::factory()->peserta()->create(['email' => 'expired@example.test']);
        $this->post(route('password.email'), ['email' => $user->email])->assertRedirect(route('password.otp.form'));
        $code = null;
        Notification::assertSentOnDemand(PasswordResetOtpNotification::class, function ($notification) use (&$code): bool {
            $code = $notification->code;

            return true;
        });

        $this->travel(11)->minutes();
        $this->from(route('password.otp.form'))->post(route('password.otp.reset'), [
            'code' => $code,
            'password' => 'New-secure-password-123',
            'password_confirmation' => 'New-secure-password-123',
        ])->assertSessionHasErrors('code');

        $this->assertDatabaseHas('password_reset_otps', ['email' => $user->email]);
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
            'password' => 'New-password-12345',
            'password_confirmation' => 'New-password-12345',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('New-password-12345', $user->fresh()->password));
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

    public function test_unverified_user_must_verify_email_before_access_and_can_verify_signed_link(): void
    {
        Notification::fake();
        $user = User::factory()->peserta()->unverified()->create(['email' => 'verify@example.test']);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertRedirect(route('verification.notice'));
        $this->get(route('verification.notice'))->assertOk()->assertSee($user->email);

        $this->post(route('verification.send'))->assertRedirect();
        Notification::assertSentTo($user, VerifyEmail::class);

        $signedUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $this->get($signedUrl)->assertRedirect(route('dashboard'));
        $this->assertNotNull($user->fresh()->email_verified_at);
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
        $participant->refresh();

        $this->post(route('admin.pengguna.password-reset', $participant))
            ->assertRedirect()
            ->assertSessionHas('success');

        Notification::assertSentOnDemand(PasswordResetOtpNotification::class, function ($notification, array $channels, $notifiable) use ($participant): bool {
            return $channels === ['mail'] && $notifiable->routeNotificationFor('mail') === $participant->email;
        });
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
