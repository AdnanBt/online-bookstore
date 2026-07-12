import { test, expect } from '@playwright/test';
import fs from 'fs';

test('Extract Books Data', async ({ page }) => {

  // 1. LOGIN
  await page.goto('http://127.0.0.1:8000/login');

  await page.fill('input[type="email"]', 'daanibutt596@gmail.com');
  await page.fill('input[type="password"]', '12345678');
  await page.click('button[type="submit"]');

  await page.waitForTimeout(3000);

  // 2. GO TO BOOKS PAGE
  await page.goto('http://127.0.0.1:8000/books');

  console.log('Books page opened');

  // 3. EXTRACT DATA FROM CARDS 
  const books = await page.$$eval('.bg-white.shadow-lg', cards => {
    return cards.slice(0, 10).map(card => {

      const title = card.querySelector('h3 span')?.innerText.trim();

      const author = card.querySelector('p span')?.innerText.trim();

    const category = card.querySelector('.bg-blue-100')?.innerText.replace(/\s+/g, ' ').trim();
      const price = card.innerText.match(/\$\d+(\.\d+)?/)?.[0];

      return {
        title,
        author,
        category,
        price
      };
    });
  });

  // DEBUG OUTPUT
  console.log('Books extracted:', books.length);
  console.log(books);

  // 4. SAVE FILE 
  const filePath = './books-data.json';

  fs.writeFileSync(filePath, JSON.stringify(books, null, 2));

  console.log('Data saved:', filePath);
});