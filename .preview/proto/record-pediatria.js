// Films the Pediatría growth chart (local stand-in page): the visits plotting in, then a hover sweep.
const { chromium } = require('/Users/gerardom/Projects/motion-graphics/node_modules/playwright');
(async () => {
  const b = await chromium.launch({ args: ['--use-angle=metal', '--enable-gpu', '--ignore-gpu-blocklist'] });
  const ctx = await b.newContext({ viewport: { width: 1710, height: 1000 }, recordVideo: { dir: "out/rec-ped", size: { width: 1710, height: 1000 } } });
  await ctx.addInitScript(() => { try { localStorage.setItem('drmejia_analytics_consent', 'denied'); } catch (e) {} });
  const p = await ctx.newPage();
  await p.goto('http://127.0.0.1:8770/pediatria/', { waitUntil: 'domcontentloaded' });
  await p.mouse.move(700, 600);
  await p.waitForTimeout(7200);
  const st = await p.evaluate(() => { const r = document.querySelector('.mx-stage').getBoundingClientRect(); return [r.left, r.top, r.width, r.height]; });
  const y = st[1] + st[3] * 0.45;
  for (let i = 0; i <= 90; i++) { await p.mouse.move(st[0] + st[2] * (0.05 + 0.9 * i / 90), y); await p.waitForTimeout(40); }
  await p.waitForTimeout(800);
  for (let i = 0; i <= 40; i++) { await p.mouse.move(st[0] + st[2] * (0.95 - 0.5 * i / 40), y); await p.waitForTimeout(40); }
  await p.waitForTimeout(1500);
  await ctx.close(); await b.close();
})();
