<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\PasswordResetOtpNotification;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AkunProfilBelajarGapTest extends TestCase
{
    use RefreshDatabase;

    // -------------------------------------------------------------------------
    // Akun_Akses (TS.AUTH.*)
    // -------------------------------------------------------------------------

    public function test_registration_rejects_empty_required_fields_and_short_password(): void
    {
        $this->post(route('daftar.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'alamat', 'no_telp', 'pendidikan_terakhir', 'pekerjaan', 'ktp', 'password']);

        $this->post(route('daftar.store'), [
            'name' => 'Peserta Baru',
            'email' => 'shortpass@example.test',
            'alamat' => 'Jl. Merdeka 1',
            'no_telp' => '081234567890',
            'pendidikan_terakhir' => 'S1',
            'pekerjaan' => 'Wiraswasta',
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'password' => 'pendek123',
            'password_confirmation' => 'pendek123',
        ])->assertSessionHasErrors(['password']);
    }

    public function test_unverified_user_can_resend_verification_and_invalid_signature_is_rejected(): void
    {
        Notification::fake();
        $user = User::factory()->peserta()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($user, VerifyEmail::class);

        $invalidUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1('wrong-email@example.test')]
        );

        $this->actingAs($user)
            ->get($invalidUrl)
            ->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_otp_resend_respects_cooldown_period(): void
    {
        Notification::fake();
        $user = User::factory()->peserta()->create(['email' => 'cooldown@example.test']);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.otp.form'));

        // Resend immediately within 60s cooldown should not send another OTP
        $this->post(route('password.otp.resend'))
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentOnDemandTimes(PasswordResetOtpNotification::class, 1);

        // Travel past 60s cooldown and resend again
        $this->travel(65)->seconds();

        $this->post(route('password.otp.resend'))
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentOnDemandTimes(PasswordResetOtpNotification::class, 2);
    }

    // -------------------------------------------------------------------------
    // Profil_Pengguna (TS.USER.*)
    // -------------------------------------------------------------------------

    public function test_user_can_view_own_profile_and_manage_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->peserta()->create(['name' => 'Siti Aminah']);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Siti Aminah');

        // Valid photo upload
        $validPhoto = UploadedFile::fake()->image('avatar.png', 200, 200);
        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'profile_photo' => $validPhoto,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $storedPath = $user->fresh()->profile_photo_path;
        $this->assertNotNull($storedPath);
        Storage::disk('public')->assertExists($storedPath);

        // Remove profile photo
        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'remove_profile_photo' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNull($user->fresh()->profile_photo_path);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_profile_photo_rejects_invalid_format_and_oversized_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->peserta()->create();

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'profile_photo' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['profile_photo']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'profile_photo' => UploadedFile::fake()->image('huge.png', 400, 400)->size(2500),
            ])
            ->assertSessionHasErrors(['profile_photo']);
    }

    public function test_password_change_rejects_wrong_current_password_and_email_change_resets_verification(): void
    {
        Notification::fake();
        $user = User::factory()->peserta()->create([
            'password' => Hash::make('PasswordLama1234!'),
        ]);

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'PasswordSalah123!',
                'password' => 'PasswordBaru1234!',
                'password_confirmation' => 'PasswordBaru1234!',
            ])
            ->assertSessionHasErrors(['current_password']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'email' => 'email-baru@example.test',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $freshUser = $user->fresh();
        $this->assertSame('email-baru@example.test', $freshUser->email);
        $this->assertNull($freshUser->email_verified_at);
        Notification::assertSentTo($freshUser, VerifyEmail::class);
    }

    public function test_super_admin_can_search_paginate_and_delete_eligible_user(): void
    {
        $superAdmin = User::factory()->create(['name' => 'AA Super Admin', 'role' => User::ROLE_SUPER_ADMIN]);
        User::factory()->peserta()->count(14)->create();
        $target = User::factory()->peserta()->create([
            'name' => 'Zulfa Target',
            'email' => 'zulfa.target@example.test',
            'no_telp' => '08999888777',
        ]);

        // Search by name / email / phone
        $this->actingAs($superAdmin)
            ->get(route('admin.pengguna.index', ['q' => '08999888777']))
            ->assertOk()
            ->assertSee('Zulfa Target');

        // Pagination 10 vs 20
        $this->actingAs($superAdmin)
            ->get(route('admin.pengguna.index', ['per_page' => 10]))
            ->assertOk()
            ->assertViewHas('perPage', 10)
            ->assertViewHas('users', fn ($users): bool => $users->count() === 10);

        $this->actingAs($superAdmin)
            ->get(route('admin.pengguna.index', ['per_page' => 20]))
            ->assertOk()
            ->assertViewHas('perPage', 20)
            ->assertViewHas('users', fn ($users): bool => $users->count() === 16);

        // Delete eligible user
        $this->actingAs($superAdmin)
            ->delete(route('admin.pengguna.destroy', $target))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    // -------------------------------------------------------------------------
    // Belajar_dan_Tes (TS.LEARN.*)
    // -------------------------------------------------------------------------

    public function test_super_admin_dashboard_and_guest_module_protection(): void
    {
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        User::factory()->peserta()->create();

        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('systemSummary', fn ($summary): bool => is_array($summary) && $summary['pengguna'] === 2);

        auth()->logout();

        $this->get(route('module'))
            ->assertRedirect(route('login'));
    }

    public function test_pre_test_validates_incomplete_or_invalid_answers_and_enforces_attempts_and_best_score(): void
    {
        $peserta = User::factory()->peserta()->create();
        $soal = config('soal.soal');
        $questionIds = array_keys($soal);

        // Cannot open or submit post-test before pre-test
        $this->actingAs($peserta)
            ->get(route('post_test'))
            ->assertRedirect(route('pre_test'));

        $this->actingAs($peserta)
            ->postJson(route('submit_post_test'), [])
            ->assertStatus(422);

        // Open pre-test to initialize session question order
        $this->actingAs($peserta)->get(route('pre_test'))->assertOk();

        // Incomplete answers rejected
        $this->actingAs($peserta)
            ->postJson(route('submit_pre_test'), ['q'.$questionIds[0] => 'A'])
            ->assertStatus(422);

        // Out-of-option answer rejected
        $invalidAnswers = [];
        foreach ($soal as $id => $item) {
            $invalidAnswers['q'.$id] = 'Z';
        }
        $this->actingAs($peserta)
            ->postJson(route('submit_pre_test'), $invalidAnswers)
            ->assertStatus(422);

        // Attempt 1: all correct -> high score
        $correctAnswers = [];
        $wrongAnswers = [];
        foreach ($soal as $id => $item) {
            $correctAnswers['q'.$id] = $item['kunci'];
            $otherOption = collect(array_keys($item['opsi']))->first(fn ($opt): bool => $opt !== $item['kunci']);
            $wrongAnswers['q'.$id] = $otherOption;
        }

        $this->actingAs($peserta)
            ->postJson(route('submit_pre_test'), $correctAnswers)
            ->assertOk()
            ->assertJsonPath('attempt', 1);

        $bestScore = (int) $peserta->testResult()->first()->pre_test_score;
        $this->assertGreaterThan(0, $bestScore);

        // Attempt 2: all wrong -> best score preserved
        $peserta->refresh();
        $this->actingAs($peserta)->get(route('pre_test'))->assertOk();
        $this->actingAs($peserta)
            ->postJson(route('submit_pre_test'), $wrongAnswers)
            ->assertOk()
            ->assertJsonPath('score', 0)
            ->assertJsonPath('best', $bestScore);

        $this->assertSame($bestScore, (int) $peserta->testResult()->first()->pre_test_score);

        // Attempt 3 (reaches baseMaxAttempts = 3)
        $this->actingAs($peserta)->get(route('pre_test'))->assertOk();
        $this->actingAs($peserta)
            ->postJson(route('submit_pre_test'), $wrongAnswers)
            ->assertOk()
            ->assertJsonPath('remaining', 0);

        // Attempt 4 blocked because no session/attempts left
        $this->actingAs($peserta)->get(route('pre_test'))->assertOk();
        $this->actingAs($peserta)
            ->postJson(route('submit_pre_test'), $correctAnswers)
            ->assertStatus(422);
    }

    public function test_admin_can_grant_extra_attempts_within_limit_and_is_rejected_above_max(): void
    {
        $admin = User::factory()->adminPelatihan()->create();
        $peserta = User::factory()->peserta()->create();

        // Grant 3 extra attempts (3 + 3 = 6 <= 10)
        $this->actingAs($admin)
            ->post(route('evaluasi.attempts.grant', $peserta), [
                'jenis' => 'pre',
                'jumlah' => 3,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(3, (int) $peserta->testResult()->first()->pre_test_extra_attempts);

        // Granting 5 more would exceed max_total_attempts (6 + 5 = 11 > 10)
        $this->actingAs($admin)
            ->post(route('evaluasi.attempts.grant', $peserta), [
                'jenis' => 'pre',
                'jumlah' => 5,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(3, (int) $peserta->testResult()->first()->pre_test_extra_attempts);
    }
}
