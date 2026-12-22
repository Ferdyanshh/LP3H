import { test, expect } from '@playwright/test';
import { loginAsPeserta, dismissTourIfPresent } from './helpers/auth.js';

test.describe('Simulasi NIB (OSS) E2E', () => {
  test.beforeEach(async ({ page }) => {
    await loginAsPeserta(page);
  });

  test('TS.NIB.003 & TS.NIB.009: OSS registration form and replayable tour guide', async ({ page }) => {
    await page.goto('/simulasi/nib/daftar');
    await dismissTourIfPresent(page);

    // Panduan button can replay the tour
    await page.click('#btnPanduanDaftar');
    await expect(page.locator('.driver-popover')).toBeVisible();
    await dismissTourIfPresent(page);

    // Auto-fill helper populates registration fields
    await expect(page.locator('#btnIsiOtomatisDaftar')).toBeVisible();
    await page.click('#btnIsiOtomatisDaftar');
    await expect(page.locator('#nik')).not.toHaveValue('');
    await expect(page.locator('#email')).not.toHaveValue('');
  });

  test('TS.NIB.005, TS.NIB.006, TS.NIB.007, TS.NIB.008: NIB form validation, submission, and SiHalal handoff', async ({ page }) => {
    await page.goto('/simulasi/nib/formulir');
    await dismissTourIfPresent(page);

    // TS.NIB.006: Trying to jump/submit with empty required fields keeps user on step 1 or triggers HTML5/JS validation
    await expect(page.locator('#f_nik')).toBeVisible();
    const isNikRequired = await page.locator('#f_nik').getAttribute('required');
    expect(isNikRequired).not.toBeNull();

    // TS.NIB.005: Use "Isi Semua Data Contoh" to populate steps 1-5 and select KBLI
    await page.click('#btnIsiSemua');
    await expect(page.locator('#f_nama_usaha')).not.toHaveValue('');
    await expect(page.locator('#f_kbli')).not.toHaveValue('');

    // Advance step-by-step through steps 1 -> 5 and submit to Terbit NIB
    for (const stepNum of [1, 2, 3, 4]) {
      await page.locator(`#step${stepNum} button:has-text("Lanjut")`).click();
    }
    await expect(page.locator('#step5')).toBeVisible();

    await Promise.all([
      page.waitForURL('**/simulasi/nib/terbit'),
      page.locator('#step5 button[type="submit"]').click(),
    ]);

    // TS.NIB.007 & TS.NIB.008: NIB certificate issued & sessionStorage populated for SiHalal
    await expect(page).toHaveURL(/\/simulasi\/nib\/terbit$/);
    const sihalalNib = await page.evaluate(() => sessionStorage.getItem('sim_sihalal_nib'));
    expect(sihalalNib).toBeTruthy();
  });
});
