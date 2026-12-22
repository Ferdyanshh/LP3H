import { expect } from '@playwright/test';

export async function loginAsPeserta(page) {
  await page.goto('/login');
  await page.fill('input[name="email"]', 'peserta@lp3h.test');
  await page.fill('input[name="password"]', 'password');
  await Promise.all([
    page.waitForURL('**/dashboard'),
    page.click('button[type="submit"]'),
  ]);
  await expect(page).toHaveURL(/\/dashboard$/);
}

export async function dismissTourIfPresent(page) {
  await page.locator('.driver-popover-close-btn').first().waitFor({ state: 'visible', timeout: 1200 }).catch(() => {});
  for (let i = 0; i < 3; i++) {
    const closeBtn = page.locator('.driver-popover-close-btn');
    if ((await closeBtn.count()) > 0 && (await closeBtn.first().isVisible())) {
      await closeBtn.first().click();
      await page.waitForTimeout(150);
    } else {
      break;
    }
  }
}
