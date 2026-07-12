import { test, expect } from '@playwright/test';

test('Bookstore Login Test', async ({ page }) => {

  // open login page
  await page.goto('http://127.0.0.1:8000/login');

  // fill credentials
  await page.fill('input[type="email"]', 'daanibutt596@gmail.com');
  await page.fill('input[type="password"]', '12345678');

  // click login
  await page.click('button[type="submit"]');

  // wait for navigation
  await page.waitForTimeout(3000);

});