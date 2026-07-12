import { test, expect } from '@playwright/test';

test('User Signup Automation', async ({ page }) => {

  // 1. Open register page
  await page.goto('http://127.0.0.1:8000/register');

  // 2. Fill signup form (Laravel default fields)
  await page.fill('input[name="name"]', 'Test User');
  await page.fill('input[name="email"]', 'testuser' + Date.now() + '@gmail.com');
  await page.fill('input[name="password"]', '12345678');
  await page.fill('input[name="password_confirmation"]', '12345678');

  // 3. Submit form
  await page.click('button[type="submit"]');

  // 4. Wait for redirect after registration
  await page.waitForLoadState('networkidle');

  // 5. Verify user is logged in (dashboard or home)
  await expect(page).toHaveURL(/dashboard|books|\/$/);

  console.log('Signup successful');
});