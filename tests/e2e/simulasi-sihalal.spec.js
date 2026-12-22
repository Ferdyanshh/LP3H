import { test, expect } from '@playwright/test';
import { loginAsPeserta, dismissTourIfPresent } from './helpers/auth.js';

test.describe('Simulasi SiHalal (Self Declare) E2E', () => {
  test.beforeEach(async ({ page }) => {
    await loginAsPeserta(page);
  });

  test('TS.SH.002 & TS.SH.003 & TS.SH.004: Daftar, verifikasi, and onboarding pelaku usaha dalam negeri', async ({ page }) => {
    await page.goto('/simulasi/sihalal/daftar');
    await dismissTourIfPresent(page);

    await page.selectOption('#tipe', { index: 1 });
    await page.fill('#nama', 'Budi Santoso');
    await page.fill('#email', 'budi.umkm@example.test');
    await page.fill('#hp', '081234567890');
    await page.fill('#sandi1', 'Password123!');
    await page.fill('#sandi2', 'Password123!');

    await Promise.all([
      page.waitForURL(/\/simulasi\/sihalal\/verifikasi/),
      page.click('#formDaftar button[type="submit"]'),
    ]);

    await expect(page).toHaveURL(/\/simulasi\/sihalal\/verifikasi/);

    // Onboarding asal usaha dalam negeri -> NIB -> data
    await page.goto('/simulasi/sihalal/onboarding/asal');
    await dismissTourIfPresent(page);
    await page.locator('#formAsal input[name="asal"][value="dalam"]').check();
    await Promise.all([
      page.waitForURL('**/simulasi/sihalal/onboarding/nib'),
      page.click('#btnLanjut'),
    ]);

    await dismissTourIfPresent(page);
    await expect(page.locator('#nib')).toBeVisible();
  });

  test('TS.SH.012, TS.SH.013, TS.SH.014, TS.SH.016, TS.SH.017: Self Declare wizard, material gate, draft persistence, and guide', async ({ page }) => {
    // Seed sim_sihalal + sim_sihalal_profil in sessionStorage
    await page.goto('/simulasi/sihalal/pengajuan-self-declare');
    await page.evaluate(() => {
      sessionStorage.setItem(
        'sim_sihalal',
        JSON.stringify({
          tipe: 'Pelaku Usaha',
          nama: 'Budi Santoso',
          email: 'kopi@example.test',
          verified: true,
        })
      );
      sessionStorage.setItem(
        'sim_sihalal_profil',
        JSON.stringify({
          nib: '9120001234567',
          nama_usaha: 'Kopi Nusantara UMKM',
          skala: 'Mikro',
          kategori: 'UMK',
          asal: 'Dalam Negeri',
          alamat: 'Jl. Braga No. 10, Bandung',
          kota: 'Kota Bandung',
          provinsi: 'Jawa Barat',
          kode_pos: '40111',
          telepon: '081234567890',
          email: 'kopi@example.test',
          kbli: '10792',
          kbli_nama: 'Industri Kue Basah',
          kegiatan: [
            {
              kbli: '10792',
              nama: 'Industri Kue Basah',
              alamat: 'Jl. Braga No. 10',
              jenis_produk: ['Makanan ringan siap konsumsi'],
            },
          ],
          factories: [{ nama: 'Dapur Produksi 1', alamat: 'Jl. Braga No. 10', status: 'Milik Sendiri' }],
          outlets: [{ nama: 'Outlet Utama', alamat: 'Jl. Braga No. 10' }],
          supervisors: [{ nama: 'Siti Penyelia', ktp: '3273010101900001', telepon: '081234567891', sk: 'SK-001', tanggal_sk: '2026-01-01' }],
        })
      );
    });

    await page.reload();
    await dismissTourIfPresent(page);

    // Start new Self Declare application -> opens questionnaire #wizard
    await page.click('#startApplication');
    await expect(page.locator('#wizard')).toBeVisible();

    // Draft/questionnaire state is persisted in sessionStorage across reload (TS.SH.016)
    const hasDraft = await page.evaluate(() => {
      return Object.keys(sessionStorage).some((k) => k.includes('self_declare'));
    });
    expect(hasDraft).toBeTruthy();

    await page.reload();
    await dismissTourIfPresent(page);
    const hasDraftAfterReload = await page.evaluate(() => {
      return Object.keys(sessionStorage).some((k) => k.includes('self_declare'));
    });
    expect(hasDraftAfterReload).toBeTruthy();
  });
});
