<?php

namespace Tests\Feature;

use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_http_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_rbac_blocks_cross_role_access_to_admin_and_finance_routes(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $adminPelatihan = User::factory()->create(['role' => User::ROLE_ADMIN_PELATIHAN]);
        $adminKeuangan = User::factory()->create(['role' => User::ROLE_ADMIN_KEUANGAN]);

        $this->actingAs($peserta)->get('/keuangan')->assertRedirect('/dashboard');
        $this->actingAs($peserta)->get('/admin/pengguna')->assertRedirect('/dashboard');
        $this->actingAs($peserta)->get('/evaluasi')->assertRedirect('/dashboard');

        $this->actingAs($adminPelatihan)->get('/keuangan')->assertRedirect('/dashboard');
        $this->actingAs($adminPelatihan)->get('/admin/pengguna')->assertRedirect('/dashboard');

        $this->actingAs($adminKeuangan)->get('/evaluasi')->assertRedirect('/dashboard');
        $this->actingAs($adminKeuangan)->get('/admin/pengguna')->assertRedirect('/dashboard');
    }

    public function test_peserta_cannot_download_another_peserta_private_task_attachment(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('tugas/rahasia.pdf', 'dummy-pdf-content');

        $owner = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $otherPeserta = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $adminPelatihan = User::factory()->create(['role' => User::ROLE_ADMIN_PELATIHAN]);

        $tugas = Tugas::create([
            'nama_pendamping' => $owner->name,
            'email_pendamping' => $owner->email,
            'status' => Tugas::STATUS_MENUNGGU,
            'user_id' => $owner->id,
            'dokumen_nib' => 'tugas/rahasia.pdf',
        ]);

        // IDOR check: peserta lain harus ditolak (403)
        $this->actingAs($otherPeserta)
            ->get(route('tugas.attachment', ['tugas' => $tugas->id, 'field' => 'dokumen_nib']))
            ->assertForbidden();

        // Pemilik berkas & admin pelatihan diizinkan mengunduh
        $this->actingAs($owner)
            ->get(route('tugas.attachment', ['tugas' => $tugas->id, 'field' => 'dokumen_nib']))
            ->assertOk();

        $this->actingAs($adminPelatihan)
            ->get(route('tugas.attachment', ['tugas' => $tugas->id, 'field' => 'dokumen_nib']))
            ->assertOk();
    }

    public function test_registration_stores_ktp_on_private_local_disk_only(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $response = $this->post(route('daftar.store'), [
            'name' => 'Peserta Baru',
            'email' => 'peserta.baru@example.com',
            'alamat' => 'Jl. Telekomunikasi No. 1, Bandung',
            'no_telp' => '081234567890',
            'pendidikan_terakhir' => 'S1',
            'pekerjaan' => 'Pendamping',
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'password' => 'PasswordKuat123!',
            'password_confirmation' => 'PasswordKuat123!',
        ]);

        $response->assertRedirect(route('login'));

        $user = User::where('email', 'peserta.baru@example.com')->firstOrFail();
        Storage::disk('local')->assertExists($user->ktp_path);
        Storage::disk('public')->assertMissing($user->ktp_path);
    }

    public function test_sensitive_personal_fields_are_encrypted_at_rest_and_transparently_decrypted(): void
    {
        $plainAlamat = 'Jl. Rahasia No. 42, Kabupaten Bandung';
        $plainPhone = '081298765432';

        $user = User::factory()->create([
            'alamat' => $plainAlamat,
        ]);

        $tugas = Tugas::create([
            'nama_pendamping' => $user->name,
            'email_pendamping' => $user->email,
            'nomor_hp' => $plainPhone,
            'status' => Tugas::STATUS_MENUNGGU,
            'user_id' => $user->id,
        ]);

        // Raw value di database tidak boleh berupa plaintext
        $rawAlamat = DB::table('users')->where('id', $user->id)->value('alamat');
        $rawPhone = DB::table('tugas')->where('id', $tugas->id)->value('nomor_hp');

        $this->assertNotSame($plainAlamat, $rawAlamat);
        $this->assertNotSame($plainPhone, $rawPhone);
        $this->assertStringNotContainsString('Rahasia', (string) $rawAlamat);
        $this->assertStringNotContainsString($plainPhone, (string) $rawPhone);

        // Eloquent tetap mendekripsi secara transparan saat dibaca
        $this->assertSame($plainAlamat, $user->fresh()->alamat);
        $this->assertSame($plainPhone, $tugas->fresh()->nomor_hp);
    }
}
