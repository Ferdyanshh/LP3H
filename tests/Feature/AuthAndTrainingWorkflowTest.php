<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\TestResult;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndTrainingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_participant_can_register_with_pdf_identity_document(): void
    {
        Storage::fake('local');

        $response = $this->post(route('daftar.store'), [
            'name' => 'Peserta Uji',
            'email' => 'peserta@example.test',
            'alamat' => 'Bandung',
            'no_telp' => '081234567890',
            'pendidikan_terakhir' => 'SMA',
            'pekerjaan' => 'Pelaku Usaha',
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'password' => 'Passphrase-12345',
            'password_confirmation' => 'Passphrase-12345',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => 'peserta@example.test',
            'role' => 'peserta',
        ]);
        $user = User::where('email', 'peserta@example.test')->firstOrFail();
        $this->assertSame('Bandung', $user->alamat);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_duplicate_email_and_non_pdf_identity_document(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->from(route('daftar'))->post(route('daftar.store'), [
            'name' => 'Peserta Uji',
            'email' => 'existing@example.test',
            'alamat' => 'Bandung',
            'no_telp' => '081234567890',
            'pendidikan_terakhir' => 'SMA',
            'pekerjaan' => 'Pelaku Usaha',
            'ktp' => UploadedFile::fake()->create('ktp.jpg', 100, 'image/jpeg'),
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('daftar'))
            ->assertSessionHasErrors(['email', 'ktp']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_participant_can_login_and_logout(): void
    {
        $participant = User::factory()->peserta()->create([
            'email' => 'peserta@example.test',
            'password' => 'password123',
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'peserta@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($participant);
        $this->post(route('logout_user'))->assertRedirect(route('index'));
        $this->assertGuest();
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->peserta()->create(['email' => 'peserta@example.test']);

        $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'peserta@example.test',
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('danger');

        $this->assertGuest();
    }

    public function test_participant_can_submit_pre_and_post_tests_and_scores_are_updated(): void
    {
        $participant = User::factory()->peserta()->create();
        $questions = config('soal.soal');
        $correctAnswers = collect($questions)
            ->mapWithKeys(fn (array $question, int $number): array => ["q{$number}" => $question['kunci']])
            ->all();
        $maximumScore = collect($questions)->sum('poin');

        $wrongAnswers = collect($questions)
            ->mapWithKeys(function (array $question, int $number): array {
                $wrongOption = collect(array_keys($question['opsi']))
                    ->first(fn (string $option): bool => $option !== $question['kunci']);

                return ["q{$number}" => $wrongOption];
            })
            ->all();

        $this->actingAs($participant)->get(route('pre_test'))->assertOk();
        $this->actingAs($participant)
            ->postJson(route('submit_pre_test'), $correctAnswers)
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('score', $maximumScore);

        $this->actingAs($participant->fresh())->get(route('post_test'))->assertOk();
        $this->actingAs($participant->fresh())
            ->postJson(route('submit_post_test'), $wrongAnswers)
            ->assertOk()
            ->assertJsonPath('score', 0);

        $this->assertDatabaseCount('test_results', 1);
        $this->assertDatabaseHas('test_results', [
            'user_id' => $participant->id,
            'pre_test_score' => $maximumScore,
            'post_test_score' => 0,
        ]);
    }

    public function test_participant_can_submit_practical_task_with_supported_attachments(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $participant = User::factory()->peserta()->create();
        $imageContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/7v8AAAAASUVORK5CYII=', true);

        $response = $this->actingAs($participant)->post(route('input_tugas.store'), [
            'namaPendamping' => 'Pendamping Uji',
            'emailPendamping' => 'pendamping@example.test',
            'nomorHP' => '081234567890',
            'namaPerusahaan' => 'Usaha Uji',
            'bidangUsaha' => 'Makanan',
            'jenisTugas' => 'Simulasi NIB dan SiHalal',
            'deskripsiTugas' => 'Mengisi data simulasi.',
            'dokumenNIB' => UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf'),
            'dokumenSJPH' => UploadedFile::fake()->create('sjph.pdf', 100, 'application/pdf'),
            'screenshotOSS' => UploadedFile::fake()->createWithContent('oss.png', $imageContent),
            'screenshotSiHalal' => UploadedFile::fake()->createWithContent('sihalal.png', $imageContent),
            'laporanTugas' => UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('input_tugas'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('tugas', [
            'user_id' => $participant->id,
            'nama_perusahaan' => 'Usaha Uji',
            'status' => Tugas::STATUS_MENUNGGU,
        ]);

        $task = Tugas::query()->firstOrFail();
        $this->assertCount(5, $task->lampiran());
        foreach ($task->lampiran() as $path) {
            Storage::disk('local')->assertExists($path);
            Storage::disk('public')->assertMissing($path);
        }

        $this->actingAs($participant)->get(route('tugas.attachment', [$task, 'dokumen_nib']))->assertOk();
        $otherParticipant = User::factory()->peserta()->create();
        $this->actingAs($otherParticipant)->get(route('tugas.attachment', [$task, 'dokumen_nib']))->assertForbidden();
        $financeAdmin = User::factory()->adminKeuangan()->create();
        $this->actingAs($financeAdmin)->get(route('tugas.attachment', [$task, 'dokumen_nib']))->assertForbidden();
    }

    public function test_practical_task_rejects_invalid_attachment_and_missing_required_contact(): void
    {
        $participant = User::factory()->peserta()->create();

        $this->actingAs($participant)
            ->from(route('input_tugas'))
            ->post(route('input_tugas.store'), [
                'namaPendamping' => '',
                'emailPendamping' => 'bukan-email',
                'dokumenNIB' => UploadedFile::fake()->create('nib.exe', 100, 'application/octet-stream'),
            ])
            ->assertRedirect(route('input_tugas'))
            ->assertSessionHasErrors(['namaPendamping', 'emailPendamping', 'dokumenNIB']);

        $this->assertDatabaseCount('tugas', 0);
    }

    public function test_admin_can_create_update_and_delete_schedule(): void
    {
        $admin = User::factory()->admin()->create();
        $payload = [
            'tanggal' => '2026-12-10',
            'waktu' => '09:30',
            'kegiatan' => 'Pelatihan Self Declare',
            'pic_narasumber' => 'Narasumber Uji',
        ];

        $this->actingAs($admin)->post(route('jadwal.store'), $payload)
            ->assertRedirect(route('jadwal'));
        $schedule = Jadwal::query()->firstOrFail();
        $this->assertDatabaseHas('jadwal', ['id' => $schedule->id, 'kegiatan' => 'Pelatihan Self Declare']);

        $this->put(route('edit_jadwal.update', $schedule), [
            ...$payload,
            'kegiatan' => 'Pelatihan NIB',
        ])->assertRedirect(route('jadwal'));
        $this->assertDatabaseHas('jadwal', ['id' => $schedule->id, 'kegiatan' => 'Pelatihan NIB']);

        $this->delete(route('hapus_jadwal', $schedule))->assertRedirect(route('jadwal'));
        $this->assertDatabaseMissing('jadwal', ['id' => $schedule->id]);
    }

    public function test_admin_schedule_rejects_invalid_time_and_peserta_cannot_manage_it(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->from(route('jadwal'))->post(route('jadwal.store'), [
            'tanggal' => '2026-12-10',
            'waktu' => '25:80',
            'kegiatan' => 'Pelatihan',
            'pic_narasumber' => 'Narasumber',
        ])->assertRedirect(route('jadwal'))
            ->assertSessionHasErrors('waktu');
        $this->assertDatabaseCount('jadwal', 0);

        $participant = User::factory()->peserta()->create();
        $this->actingAs($participant)->get(route('jadwal'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_approve_or_reject_submitted_task(): void
    {
        $admin = User::factory()->admin()->create();
        $task = Tugas::create([
            'nama_pendamping' => 'Pendamping Uji',
            'email_pendamping' => 'pendamping@example.test',
            'status' => Tugas::STATUS_MENUNGGU,
        ]);

        $this->actingAs($admin)->post(route('update_tugas_status'), [
            'tugas_id' => $task->id,
            'status' => Tugas::STATUS_REJECTED,
            'alasan' => 'Berkas belum lengkap.',
        ])->assertRedirect(route('penilaian'));

        $this->assertDatabaseHas('tugas', [
            'id' => $task->id,
            'status' => Tugas::STATUS_REJECTED,
            'catatan_tambahan' => 'Berkas belum lengkap.',
        ]);

        $this->post(route('update_tugas_status'), [
            'tugas_id' => $task->id,
            'status' => Tugas::STATUS_APPROVED,
        ])->assertRedirect(route('penilaian'));

        $this->assertDatabaseHas('tugas', ['id' => $task->id, 'status' => Tugas::STATUS_APPROVED]);
    }

    public function test_admin_task_review_rejects_invalid_status_and_peserta_cannot_review(): void
    {
        $task = Tugas::create([
            'nama_pendamping' => 'Pendamping Uji',
            'email_pendamping' => 'pendamping@example.test',
            'status' => Tugas::STATUS_MENUNGGU,
        ]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->from(route('penilaian'))->post(route('update_tugas_status'), [
            'tugas_id' => $task->id,
            'status' => 'selesai',
        ])->assertRedirect(route('penilaian'))
            ->assertSessionHasErrors('status');

        $participant = User::factory()->peserta()->create();
        $this->actingAs($participant)->post(route('update_tugas_status'), [
            'tugas_id' => $task->id,
            'status' => Tugas::STATUS_APPROVED,
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('tugas', ['id' => $task->id, 'status' => Tugas::STATUS_MENUNGGU]);
    }

    public function test_participant_dashboard_contains_only_their_tasks_and_ordered_schedule(): void
    {
        $participant = User::factory()->peserta()->create();
        $otherParticipant = User::factory()->peserta()->create();

        Jadwal::create([
            'tanggal' => '2026-12-12',
            'waktu' => '10:00',
            'kegiatan' => 'Kegiatan Kedua',
            'pic_narasumber' => 'Narasumber',
        ]);
        Jadwal::create([
            'tanggal' => '2026-12-11',
            'waktu' => '09:00',
            'kegiatan' => 'Kegiatan Pertama',
            'pic_narasumber' => 'Narasumber',
        ]);
        $ownTask = Tugas::create([
            'nama_pendamping' => 'Pendamping Peserta',
            'email_pendamping' => 'milik@example.test',
            'nama_perusahaan' => 'Usaha Peserta',
            'status' => Tugas::STATUS_MENUNGGU,
            'user_id' => $participant->id,
        ]);
        Tugas::create([
            'nama_pendamping' => 'Pendamping Lain',
            'email_pendamping' => 'lain@example.test',
            'nama_perusahaan' => 'Usaha Lain',
            'status' => Tugas::STATUS_MENUNGGU,
            'user_id' => $otherParticipant->id,
        ]);

        $this->actingAs($participant)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('tugasList', fn ($tasks): bool => $tasks->count() === 1 && $tasks->first()->is($ownTask))
            ->assertViewHas('jadwalList', fn ($schedules): bool => $schedules->pluck('kegiatan')->all() === ['Kegiatan Pertama', 'Kegiatan Kedua']);
    }

    public function test_admin_dashboard_and_evaluation_include_multiple_participants_and_scores(): void
    {
        $admin = User::factory()->admin()->create();
        $firstParticipant = User::factory()->peserta()->create(['name' => 'Peserta A']);
        $secondParticipant = User::factory()->peserta()->create(['name' => 'Peserta B']);

        TestResult::create([
            'user_id' => $firstParticipant->id,
            'pre_test_score' => 60,
            'post_test_score' => 90,
            'progress' => 'Selesai',
            'status' => 'Lulus',
        ]);
        $firstTask = Tugas::create([
            'nama_pendamping' => 'Pendamping A',
            'email_pendamping' => 'a@example.test',
            'nama_perusahaan' => 'Usaha A',
            'status' => Tugas::STATUS_MENUNGGU,
            'user_id' => $firstParticipant->id,
        ]);
        $secondTask = Tugas::create([
            'nama_pendamping' => 'Pendamping B',
            'email_pendamping' => 'b@example.test',
            'nama_perusahaan' => 'Usaha B',
            'status' => Tugas::STATUS_MENUNGGU,
            'user_id' => $secondParticipant->id,
        ]);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('tugasList', fn ($tasks): bool => $tasks->count() === 2
                && $tasks->contains(fn (Tugas $task): bool => $task->is($firstTask))
                && $tasks->contains(fn (Tugas $task): bool => $task->is($secondTask)));

        $this->get(route('evaluasi'))
            ->assertOk()
            ->assertViewHas('kkm', 80)
            ->assertViewHas('peserta', fn ($participants): bool => $participants->count() === 2
                && $participants->first()->name === 'Peserta A'
                && $participants->first()->testResult->post_test_score === 90);
    }

    public function test_participant_can_open_training_modules_and_reference_pages(): void
    {
        $participant = User::factory()->peserta()->create();
        $routes = [
            'module',
            'module1',
            'module2',
            'module3',
            'katalog_bahan',
            'daftar_kbli',
            'pelatihan_nib',
            'pelatihan_sihalal',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($participant)->get(route($routeName))->assertOk();
        }
    }
}
