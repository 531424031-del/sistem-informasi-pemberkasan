// Skrip bantu untuk mengambil screenshot asli aplikasi.
// Bukan bagian dari aplikasi. Jalankan saat server aktif:
//   node docs/screenshot.cjs
// Membutuhkan puppeteer-core dan Chrome yang terpasang di komputer.
const path = require('path');
const fs = require('fs');

const puppeteerPath = process.env.PUPPETEER_CORE_PATH
    || path.join(process.env.TEMP || process.env.TMP || '/tmp', 'shots', 'node_modules', 'puppeteer-core');

const puppeteer = require(puppeteerPath);

const CHROME = process.env.CHROME_PATH
    || 'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe';

const BASE = process.env.APP_URL || 'http://127.0.0.1:8000';

(async () => {
    const browser = await puppeteer.launch({
        executablePath: CHROME,
        headless: 'new',
        args: ['--no-sandbox', '--disable-gpu'],
        defaultViewport: { width: 1440, height: 900, deviceScaleFactor: 2 },
    });

    const out = path.resolve(__dirname, '..', 'screenshots');
    fs.mkdirSync(out, { recursive: true });

    const shot = (page, name, options = {}) =>
        page.screenshot({ path: path.join(out, name), ...options });

    // 1. Halaman login (belum masuk)
    const guest = await browser.newPage();
    await guest.goto(BASE + '/login', { waitUntil: 'networkidle0' });
    await shot(guest, 'login.png');
    await guest.close();

    // 2. Masuk dengan akun demo
    const page = await browser.newPage();
    await page.goto(BASE + '/login', { waitUntil: 'networkidle0' });
    await page.type('#email', 'mahasiswa@contoh.id');
    await page.type('#password', 'password');
    await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle0' }),
        page.click('button[type="submit"]'),
    ]);

    await shot(page, 'dashboard.png', { fullPage: true });

    // 3. Daftar proyek
    await page.goto(BASE + '/projects', { waitUntil: 'networkidle0' });
    await shot(page, 'daftar-proyek.png', { fullPage: true });

    // 4. Form aktivitas
    await page.goto(BASE + '/projects/1/activities/create', { waitUntil: 'networkidle0' });
    await shot(page, 'form-aktivitas.png', { fullPage: true });

    // 5. Halaman jadwal proyek (penuh)
    await page.goto(BASE + '/projects/1', { waitUntil: 'networkidle0' });
    await shot(page, 'jadwal-proyek.png', { fullPage: true });

    // 6. Potongan bagian: aktivitas, Gantt, jalur kritis, diagram jaringan
    for (const [id, name] of [
        ['aktivitas', 'tabel-aktivitas.png'],
        ['gantt', 'gantt-chart.png'],
        ['jalur-kritis', 'jalur-kritis.png'],
        ['diagram-jaringan', 'diagram-jaringan.png'],
    ]) {
        const element = await page.$('#' + id);
        if (!element) continue;
        await element.screenshot({ path: path.join(out, name) });
    }

    await browser.close();
    console.log('Screenshot tersimpan di ' + out);
})();
