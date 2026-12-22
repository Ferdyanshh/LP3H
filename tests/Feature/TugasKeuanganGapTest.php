<?php

namespace Tests\Feature;

use App\Models\KeuanganTagihan;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TugasKeuanganGapTest extends TestCase
{
    use RefreshDatabase;

    // -------------------------------------------------------------------------
    // Tugas_Jadwal (TS.TASK.*)
    // -------------------------------------------------------------------------

    public function test_practical_task_rejects_missing_required_attachment_and_oversized_file(): void
    {
        Storage::fake('local');
        $peserta = User::factory()->peserta()->create();

        // Missing laporanTugas
        $this->actingAs($peserta)
            ->post(route('input_tugas.store'), [
                'namaPendamping' => 'Pendamping A',
                'emailPendamping' => 'pendamping@example.test',
                'dokumenNIB' => UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf'),
                'dokumenSJPH' => UploadedFile::fake()->create('sjph.pdf', 100, 'application/pdf'),
                'screenshotOSS' => UploadedFile::fake()->image('oss.png'),
                'screenshotSiHalal' => UploadedFile::fake()->image('sihalal.png'),
            ])
            ->assertSessionHasErrors(['laporanTugas']);

        // Oversized > 5 MB (5120 KB)
        $this->actingAs($peserta)
            ->post(route('input_tugas.store'), [
                'namaPendamping' => 'Pendamping A',
                'emailPendamping' => 'pendamping@example.test',
                'dokumenNIB' => UploadedFile::fake()->create('nib.pdf', 6000, 'application/pdf'),
                'dokumenSJPH' => UploadedFile::fake()->create('sjph.pdf', 100, 'application/pdf'),
                'screenshotOSS' => UploadedFile::fake()->image('oss.png'),
                'screenshotSiHalal' => UploadedFile::fake()->image('sihalal.png'),
                'laporanTugas' => UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['dokumenNIB']);
    }

    public function test_participant_can_view_own_task_and_admin_can_download_attachment(): void
    {
        Storage::fake('local');
        $peserta = User::factory()->peserta()->create();
        $admin = User::factory()->adminPelatihan()->create();

        $path = UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf')->store('tugas', 'local');

        $tugas = Tugas::create([
            'user_id' => $peserta->id,
            'nama_pendamping' => 'Pendamping Uji',
            'email_pendamping' => 'pendamping@example.test',
            'nama_perusahaan' => 'UMKM Sejahtera',
            'jenis_tugas' => 'Simulasi NIB dan SiHalal',
            'dokumen_nib' => $path,
            'status' => Tugas::STATUS_MENUNGGU,
        ]);

        // Participant sees own task on dashboard
        $this->actingAs($peserta)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Simulasi NIB dan SiHalal');

        // Participant can download own attachment
        $this->actingAs($peserta)
            ->get(route('tugas.attachment', ['tugas' => $tugas->id, 'field' => 'dokumen_nib']))
            ->assertOk();

        // Admin Pelatihan can download participant attachment
        $this->actingAs($admin)
            ->get(route('tugas.attachment', ['tugas' => $tugas->id, 'field' => 'dokumen_nib']))
            ->assertOk();
    }

    // -------------------------------------------------------------------------
    // Keuangan (TS.FIN.*)
    // -------------------------------------------------------------------------

    public function test_admin_cannot_create_duplicate_invoice_for_same_pu_and_can_edit_coe_independently(): void
    {
        $admin = User::factory()->admin()->create();

        $tagihan = KeuanganTagihan::create([
            'nomor_invoice' => 'INV-2026-001',
            'tanggal_invoice' => '2026-06-01',
            'nama_pu' => 'Warung Berkah',
            'nama_pendamping' => 'Budi',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        // Duplicate nomor_invoice + nama_pu rejected
        $this->actingAs($admin)
            ->post(route('keuangan.store'), [
                'nomor_invoice' => 'INV-2026-001',
                'tanggal_invoice' => '2026-06-02',
                'nama_pu' => 'Warung Berkah',
                'nama_pendamping' => 'Budi',
                'jumlah_sh' => 1,
                'status_sihalal' => 'Pengajuan',
                'status_coe' => 'Pengajuan',
                'status_fee_pendamping' => 'Belum Ditransfer',
            ])
            ->assertSessionHasErrors(['nomor_invoice']);

        // Edit tagihan: status_sihalal Terbayar while status_coe remains Pengajuan
        $this->actingAs($admin)
            ->put(route('keuangan.update', $tagihan), [
                'nomor_invoice' => 'INV-2026-001',
                'tanggal_invoice' => '2026-06-01',
                'nama_pu' => 'Warung Berkah',
                'nama_pendamping' => 'Budi',
                'jumlah_sh' => 1,
                'total_tagihan' => 175000,
                'status_sihalal' => 'Terbayar',
                'status_coe' => 'Pengajuan',
                'tanggal_masuk_lp3h' => '2026-06-10',
                'jumlah_masuk_lp3h' => 22073,
                'status_fee_pendamping' => 'Belum Ditransfer',
                'nominal_fee_pendamping' => 150000,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $fresh = $tagihan->fresh();
        $this->assertSame('Terbayar', $fresh->status_sihalal);
        $this->assertSame('Pengajuan', $fresh->status_coe);
    }

    public function test_bulk_update_rejects_more_than_500_rows(): void
    {
        $admin = User::factory()->admin()->create();
        $ids = range(1, 501);

        $this->actingAs($admin)
            ->post(route('keuangan.bulk_update'), [
                'ids' => $ids,
                'action' => 'set_pengajuan',
            ])
            ->assertSessionHasErrors(['ids']);
    }

    public function test_csv_import_supports_semicolon_upserts_existing_and_reports_unknown_headers(): void
    {
        $admin = User::factory()->admin()->create();

        KeuanganTagihan::create([
            'nomor_invoice' => 'INV-UPSERT-1',
            'tanggal_invoice' => '2026-06-01',
            'nama_pu' => 'Toko Lama',
            'nama_pendamping' => 'Andi',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        // Semicolon delimiter + upsert existing invoice/PU
        $semicolonCsv = "Nomor Invoice;Tanggal Invoice;Nama PU;Nama Pendamping;Total Tagihan;Status Pembayaran di Sihalal;Status Pembayaran di Email CoE;Tanggal masuk ke rekening LP3H;Jumlah masuk ke rekening LP3H;Jumlah SH\n"
            ."INV-UPSERT-1;01/06/2026;Toko Lama;Andi Updated;350000;Pengajuan;Pengajuan;;;2\n"
            ."INV-NEW-2;05/06/2026;Toko Baru;Dewi;175000;Pengajuan;Pengajuan;;;1\n";

        $this->actingAs($admin)
            ->post(route('keuangan.import'), [
                'file' => UploadedFile::fake()->createWithContent('import.csv', $semicolonCsv),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('keuangan_tagihan', [
            'nomor_invoice' => 'INV-UPSERT-1',
            'nama_pu' => 'Toko Lama',
            'nama_pendamping' => 'Andi Updated',
            'jumlah_sh' => 2,
        ]);
        $this->assertDatabaseHas('keuangan_tagihan', [
            'nomor_invoice' => 'INV-NEW-2',
            'nama_pu' => 'Toko Baru',
        ]);

        // Unknown CSV headers rejected with diagnostic
        $badCsv = "KolomA,KolomB,KolomC\n1,2,3\n";
        $this->actingAs($admin)
            ->post(route('keuangan.import'), [
                'file' => UploadedFile::fake()->createWithContent('bad.csv', $badCsv),
            ])
            ->assertRedirect()
            ->assertSessionHas('import_errors');
    }

    public function test_csv_export_neutralizes_formula_injection(): void
    {
        $admin = User::factory()->admin()->create();

        KeuanganTagihan::create([
            'nomor_invoice' => 'INV-SAFE-1',
            'tanggal_invoice' => '2026-06-01',
            'nama_pu' => '=CMD("calc")',
            'nama_pendamping' => '+1+1',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        $response = $this->actingAs($admin)->get(route('keuangan.export'));
        $response->assertOk();
        $content = $response->streamedContent();

        $this->assertStringContainsString("'=CMD", $content);
        $this->assertStringContainsString("'+1+1", $content);
        $this->assertStringNotContainsString(',=CMD', $content);
    }

    public function test_reconciliation_handles_unique_nominal_fallback_ambiguous_nominal_and_expired_token(): void
    {
        $admin = User::factory()->admin()->create();

        // Unique nominal invoice (no invoice number in mutation text)
        KeuanganTagihan::create([
            'nomor_invoice' => 'INV-UNIK-01',
            'tanggal_invoice' => '2026-05-01',
            'nama_pu' => 'PU Unik',
            'nama_pendamping' => 'Pendamping 1',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 33500,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        // Two invoices with identical ambiguous nominal
        foreach (['INV-AMB-01', 'INV-AMB-02'] as $idx => $inv) {
            KeuanganTagihan::create([
                'nomor_invoice' => $inv,
                'tanggal_invoice' => '2026-05-01',
                'nama_pu' => "PU Ambigu {$idx}",
                'nama_pendamping' => 'Pendamping 2',
                'total_tagihan' => 175000,
                'status_sihalal' => 'Pengajuan',
                'status_coe' => 'Pengajuan',
                'jumlah_masuk_lp3h' => 44000,
                'jumlah_sh' => 1,
                'tahun' => 2026,
                'status_fee_pendamping' => 'Belum Ditransfer',
                'nominal_fee_pendamping' => 150000,
            ]);
        }

        $mutasiTeks = "15/05/2026, CR, 33500, TRSF CR TANPA NOMOR\n"
            ."15/05/2026, CR, 44000, TRSF CR AMBIGU\n";

        $response = $this->actingAs($admin)->post(route('keuangan.rekonsiliasi'), [
            'teks_mutasi' => $mutasiTeks,
        ]);

        $response->assertRedirect(route('keuangan.index'));
        $matches = $response->getSession()->get('reconcile_matches');
        $token = $response->getSession()->get('reconcile_preview_token');

        $this->assertCount(1, $matches);
        $this->assertSame('INV-UNIK-01', $matches[0]['nomor_invoice']);

        // Expired token (> 30 minutes) is rejected
        $this->travel(35)->minutes();
        $this->actingAs($admin)->post(route('keuangan.rekonsiliasi.terapkan'), [
            'preview_token' => $token,
            'selected' => [0],
        ])->assertUnprocessable();
    }
}
