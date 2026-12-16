<?php

namespace Tests\Feature;

use App\Models\KeuanganTagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class KeuanganTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_peserta_cannot_access_keuangan(): void
    {
        // Guest dialihkan ke login
        $this->get(route('keuangan.index'))
            ->assertRedirect(route('login'));

        // Peserta dialihkan ke dashboard
        $peserta = User::factory()->peserta()->create();
        $this->actingAs($peserta)
            ->get(route('keuangan.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_view_keuangan_dashboard_and_list(): void
    {
        $admin = User::factory()->admin()->create();

        KeuanganTagihan::create([
            'nomor_invoice' => '20260112699',
            'tanggal_invoice' => '2026-01-09',
            'nama_pu' => 'Muh Abdul Latif',
            'nama_pendamping' => 'Laila Putri Faradilah, S.T.',
            'total_tagihan' => 525000,
            'status_sihalal' => 'Terbayar',
            'status_coe' => 'Terbayar',
            'tanggal_masuk_lp3h' => '2026-01-30',
            'jumlah_masuk_lp3h' => 66217,
            'jumlah_sh' => 3,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Sudah Ditransfer',
            'tanggal_transfer_pendamping' => '2026-02-02',
            'nominal_fee_pendamping' => 450000,
        ]);

        $response = $this->actingAs($admin)->get(route('keuangan.index'));

        $response->assertOk()
            ->assertSee('Manajemen Keuangan & Tagihan')
            ->assertSee('20260112699')
            ->assertSee('Muh Abdul Latif')
            ->assertSee('Laila Putri Faradilah, S.T.')
            ->assertSee('66.217');
    }

    public function test_admin_can_store_new_tagihan_with_auto_calculation(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('keuangan.store'), [
            'nomor_invoice' => '20260999999',
            'tanggal_invoice' => '2026-06-15',
            'nama_pu' => 'Warung Berkah Jaya',
            'nama_pendamping' => 'Rudi Badrudin',
            'jumlah_sh' => 2,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'status_fee_pendamping' => 'Belum Ditransfer',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('keuangan_tagihan', [
            'nomor_invoice' => '20260999999',
            'nama_pu' => 'Warung Berkah Jaya',
            'jumlah_sh' => 2,
            'total_tagihan' => 350000,
            'jumlah_masuk_lp3h' => 44146, // 2 * 22073
            'tahun' => 2026,
        ]);
    }

    public function test_admin_can_quick_toggle_status_pencairan(): void
    {
        $admin = User::factory()->admin()->create();

        $tagihan = KeuanganTagihan::create([
            'nomor_invoice' => '20260888888',
            'tanggal_invoice' => '2026-05-10',
            'nama_pu' => 'Kue Tradisional Bu Siti',
            'nama_pendamping' => 'Etin Sumartini',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        // Toggle menjadi Terbayar
        $this->actingAs($admin)->patch(route('keuangan.update_status', $tagihan), [
            'status_sihalal' => 'Terbayar',
        ])->assertRedirect();

        $tagihan->refresh();
        $this->assertEquals('Terbayar', $tagihan->status_sihalal);
        $this->assertEquals('Terbayar', $tagihan->status_coe);
        $this->assertNotNull($tagihan->tanggal_masuk_lp3h);
    }

    public function test_admin_can_quick_toggle_fee_pendamping_status(): void
    {
        $admin = User::factory()->admin()->create();

        $tagihan = KeuanganTagihan::create([
            'nomor_invoice' => '20260777777',
            'tanggal_invoice' => '2026-05-12',
            'nama_pu' => 'Sambal Cumi Mantap',
            'nama_pendamping' => 'Yeni Kurotul Aeni',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Terbayar',
            'status_coe' => 'Terbayar',
            'tanggal_masuk_lp3h' => '2026-05-20',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        $this->actingAs($admin)->patch(route('keuangan.update_fee_status', $tagihan), [
            'status_fee_pendamping' => 'Sudah Ditransfer',
        ])->assertRedirect();

        $tagihan->refresh();
        $this->assertEquals('Sudah Ditransfer', $tagihan->status_fee_pendamping);
        $this->assertNotNull($tagihan->tanggal_transfer_pendamping);
    }

    public function test_admin_can_import_csv(): void
    {
        $admin = User::factory()->admin()->create();

        $csvContent = "Nomor Invoice,Tanggal Invoice,Nama PU,Nama Pendamping,Total Tagihan,Status Pembayaran di Sihalal,Status Pembayaran di Email CoE,Tanggal masuk ke rekening LP3H,Jumlah masuk ke rekening LP3H,Jumlah SH\n";
        $csvContent .= "20260333444,12/03/2026,Bakso Malang Enak,Laila Putri Faradilah,175000,Terbayar,Terbayar,20/03/2026,22073,1\n";

        $file = UploadedFile::fake()->createWithContent('tagihan.csv', $csvContent);

        $response = $this->actingAs($admin)->post(route('keuangan.import'), [
            'file' => $file,
        ]);

        $response->assertRedirect(route('keuangan.index'));

        $this->assertDatabaseHas('keuangan_tagihan', [
            'nomor_invoice' => '20260333444',
            'nama_pu' => 'Bakso Malang Enak',
            'status_sihalal' => 'Terbayar',
        ]);
    }

    public function test_admin_can_export_csv(): void
    {
        $admin = User::factory()->admin()->create();

        KeuanganTagihan::create([
            'nomor_invoice' => '20260555666',
            'tanggal_invoice' => '2026-04-01',
            'nama_pu' => 'Keripik Tempe Renyah',
            'nama_pendamping' => 'Rudi Badrudin',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Terbayar',
            'status_coe' => 'Terbayar',
            'tanggal_masuk_lp3h' => '2026-04-15',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Sudah Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        $response = $this->actingAs($admin)->get(route('keuangan.export'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('20260555666', $response->streamedContent());
        $this->assertStringContainsString('Keripik Tempe Renyah', $response->streamedContent());
    }

    public function test_admin_can_download_csv_template(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('keuangan.template'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Nomor Invoice', $response->streamedContent());
        $this->assertStringContainsString('Jumlah masuk ke rekening LP3H', $response->streamedContent());
    }

    public function test_admin_can_bulk_update_status(): void
    {
        $admin = User::factory()->admin()->create();

        $t1 = KeuanganTagihan::create([
            'nomor_invoice' => '20260111111',
            'tanggal_invoice' => '2026-05-01',
            'nama_pu' => 'PU Satu',
            'nama_pendamping' => 'Pendamping Satu',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        $t2 = KeuanganTagihan::create([
            'nomor_invoice' => '20260222222',
            'tanggal_invoice' => '2026-05-02',
            'nama_pu' => 'PU Dua',
            'nama_pendamping' => 'Pendamping Dua',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        $this->actingAs($admin)->post(route('keuangan.bulk_update'), [
            'ids' => [$t1->id, $t2->id],
            'action' => 'set_terbayar',
        ])->assertRedirect();

        $this->assertEquals('Terbayar', $t1->fresh()->status_sihalal);
        $this->assertEquals('Terbayar', $t2->fresh()->status_sihalal);
    }

    public function test_admin_can_reconcile_bank_mutations(): void
    {
        $admin = User::factory()->admin()->create();

        $t = KeuanganTagihan::create([
            'nomor_invoice' => '20260999888',
            'tanggal_invoice' => '2026-05-01',
            'nama_pu' => 'Roti Bakar Bandung',
            'nama_pendamping' => 'Laila Putri Faradilah',
            'total_tagihan' => 175000,
            'status_sihalal' => 'Pengajuan',
            'status_coe' => 'Pengajuan',
            'jumlah_masuk_lp3h' => 22073,
            'jumlah_sh' => 1,
            'tahun' => 2026,
            'status_fee_pendamping' => 'Belum Ditransfer',
            'nominal_fee_pendamping' => 150000,
        ]);

        $mutasiTeks = "15/05/2026, CR, 22073, TRSF CR BPJPH INCENTIVE 20260999888\n";

        // Step 1: Analisis Mutasi
        $response = $this->actingAs($admin)->post(route('keuangan.rekonsiliasi'), [
            'teks_mutasi' => $mutasiTeks,
        ]);

        $response->assertRedirect(route('keuangan.index'));
        $response->assertSessionHas('reconcile_matches');
        $previewToken = $response->getSession()->get('reconcile_preview_token');
        $this->assertIsString($previewToken);

        // Step 2: Terapkan Rekonsiliasi
        $this->actingAs($admin)->post(route('keuangan.rekonsiliasi.terapkan'), [
            'preview_token' => $previewToken,
            'selected' => [0],
            'matches' => [['tagihan_id' => $t->id, 'tanggal_mutasi' => '2020-01-01', 'nominal_mutasi' => 1]],
        ])->assertRedirect(route('keuangan.index'));

        $this->assertEquals('Terbayar', $t->fresh()->status_sihalal);
        $this->assertEquals('Terbayar', $t->fresh()->status_coe);
        $this->assertSame('2026-05-15', $t->fresh()->tanggal_masuk_lp3h->format('Y-m-d'));
        $this->assertSame(22073.0, (float) $t->fresh()->jumlah_masuk_lp3h);

        $this->actingAs($admin)->post(route('keuangan.rekonsiliasi.terapkan'), [
            'preview_token' => $previewToken,
            'selected' => [0],
        ])->assertUnprocessable();
    }

    public function test_admin_cannot_apply_another_users_reconciliation_preview(): void
    {
        $firstAdmin = User::factory()->admin()->create();
        $secondAdmin = User::factory()->admin()->create();

        $response = $this->actingAs($firstAdmin)->post(route('keuangan.rekonsiliasi'), [
            'teks_mutasi' => '15/05/2026, CR, 22073, TRSF CR BPJPH INCENTIVE 20260999888',
        ]);

        $token = $response->getSession()->get('reconcile_preview_token');
        $this->actingAs($secondAdmin)->post(route('keuangan.rekonsiliasi.terapkan'), [
            'preview_token' => $token,
            'selected' => [],
        ])->assertUnprocessable();
    }

    public function test_admin_cannot_upload_excel_to_csv_import(): void
    {
        $admin = User::factory()->admin()->create();
        $file = UploadedFile::fake()->create('tagihan.xlsx', 10, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($admin)->post(route('keuangan.import'), ['file' => $file])
            ->assertSessionHasErrors('file');
    }
}
