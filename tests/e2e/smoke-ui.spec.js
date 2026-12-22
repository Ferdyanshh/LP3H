import { test, expect } from '@playwright/test';
import { loginAsPeserta } from './helpers/auth.js';

test.describe('LP3H Core UI & Navigation Smoke Tests', () => {
  test('public pages render without errors', async ({ page }) => {
    for (const path of ['/', '/tentang', '/layanan', '/kontak']) {
      const response = await page.goto(path);
      expect(response?.status()).toBe(200);
      await expect(page.locator('body')).toBeVisible();
    }
  });

  test('peserta can log in and navigate core learning & reference pages', async ({ page }) => {
    await loginAsPeserta(page);

    await expect(page.locator('h1')).toContainText('Selamat Datang');

    await page.goto('/module');
    await expect(page).toHaveURL(/\/module$/);

    await page.goto('/pre-test');
    await expect(page).toHaveURL(/\/pre-test$/);
    await expect(page.locator('#testForm')).toBeAttached();

    await page.goto('/daftar-kbli');
    await expect(page).toHaveURL(/\/daftar-kbli$/);

    await page.goto('/katalog-bahan');
    await expect(page).toHaveURL(/\/katalog-bahan$/);
  });
});
