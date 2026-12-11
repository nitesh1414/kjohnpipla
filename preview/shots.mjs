import { chromium as pwChromium } from 'playwright-core';
import chromium from '@sparticuz/chromium';

const url = process.argv[2] || 'http://127.0.0.1:8080/index.php';
const prefix = process.argv[3] || '/tmp/shot';
const width = Number(process.argv[4] || 1440);
const height = Number(process.argv[5] || 900);
const browser = await pwChromium.launch({ args: chromium.args, executablePath: await chromium.executablePath(), headless: true });
const page = await browser.newPage({ viewport: { width, height } });
const errors = [];
page.on('pageerror', (e) => errors.push(String(e)));
page.on('console', (m) => { if (m.type() === 'error' && !m.text().includes('404')) errors.push(m.text()); });
await page.goto(url, { waitUntil: 'networkidle' }).catch(()=>{});
// Sign in automatically when a CMS screen redirects to the login form.
if (process.env.ADMIN_USER && page.url().includes('/admin/')) {
  const form = await page.$('#username');
  if (form) {
    await page.fill('#username', process.env.ADMIN_USER);
    await page.fill('#password', process.env.ADMIN_PASS || '');
    await Promise.all([page.waitForLoadState('networkidle'), page.press('#password', 'Enter')]);
  }
}
// force reveal for screenshots by scrolling the whole page
await page.evaluate(async () => {
  const step = innerHeight * 0.8;
  for (let y = 0; y < document.body.scrollHeight; y += step) {
    window.scrollTo(0, y);
    await new Promise((r) => setTimeout(r, 120));
  }
  window.scrollTo(0, 0);
});
await page.waitForTimeout(600);
const total = await page.evaluate(() => document.body.scrollHeight);
const shots = Math.min(8, Math.ceil(total / height));
for (let i = 0; i < shots; i++) {
  await page.evaluate((y) => window.scrollTo(0, y), i * height);
  await page.waitForTimeout(350);
  await page.screenshot({ path: `${prefix}-${i}.png` });
}
console.log(JSON.stringify({ total, shots, errors: errors.slice(0, 5) }));
await browser.close();
