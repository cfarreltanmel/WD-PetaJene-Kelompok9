// Peta JE'NE service worker v4
// Aturan: offline atau server lambat => tampilkan versi LITE yang tersimpan.
const VERSION = 'v4';
const PAGES = 'jene-lite-' + VERSION; // hanya halaman mode Lite
const ASSETS = 'jene-assets-' + VERSION; // CSS/JS/ikon (nama file build berhash)
const OFFLINE_URL = '/offline.html';
const SLOW_MS = 3000; // sejalan dengan target muat < 3 detik
const NO_CACHE_PREFIXES = ['/lapor', '/mode', '/api', '/storage'];
const ASSET_PREFIXES = ['/build/', '/icons/'];
const ASSET_FILES = ['/manifest.json'];
const KONFIRMASI = /^\/sumur\/\d+\/konfirmasi\/?$/;

self.addEventListener('install', (event) => {
  event.waitUntil((async () => {
    await (await caches.open(PAGES)).add(OFFLINE_URL);
    const assets = await caches.open(ASSETS);
    await Promise.all(
      ['/manifest.json', '/icons/icon-192.png'].map((u) => assets.add(u).catch(() => {}))
    );
    await self.skipWaiting();
  })());
});

self.addEventListener('activate', (event) => {
  event.waitUntil((async () => {
    const keep = [PAGES, ASSETS];
    const keys = await caches.keys();
    await Promise.all(
      keys.filter((k) => k.startsWith('jene-') && !keep.includes(k)).map((k) => caches.delete(k))
    );
    await self.clients.claim();
  })());
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  const url = new URL(req.url);
  if (url.origin !== location.origin) return; // server Vite dev tidak ikut

  // Aksi POST (ganti mode, kirim laporan, konfirmasi): jangan tampilkan halaman error browser.
  // - Offline: kembali ke halaman asal (salinan Lite tersimpan).
  // - 419 (token CSRF di halaman tersimpan sudah kedaluwarsa): muat ulang halaman agar tokennya segar.
  if (req.mode === 'navigate' && req.method === 'POST') {
    const isMode = url.pathname === '/mode';
    const isKonfirmasi = KONFIRMASI.test(url.pathname);
    const isLapor = url.pathname.startsWith('/lapor');

    if (isMode || isKonfirmasi || isLapor) {
      const back = isMode
        ? (refPath(req) || '/')
        : isKonfirmasi
          ? url.pathname.replace(/\/konfirmasi\/?$/, '')
          : '/lapor';

      event.respondWith(
        fetch(req)
          .then((res) => (res.status === 419 ? Response.redirect(back, 303) : res))
          .catch(() => Response.redirect(back, 303))
      );
    }
    return;
  }
  if (req.method !== 'GET') return;

  if (req.mode === 'navigate') {
    if (NO_CACHE_PREFIXES.some((p) => url.pathname.startsWith(p))) {
      event.respondWith(fetch(req).catch(() => fallback(url)));
    } else {
      event.respondWith(handlePage(event, req, url));
    }
    return;
  }

  if (ASSET_PREFIXES.some((p) => url.pathname.startsWith(p)) || ASSET_FILES.includes(url.pathname)) {
    event.respondWith(cacheFirst(event, req));
  }
});

function refPath(req) {
  try {
    const r = new URL(req.referrer);
    return r.origin === location.origin ? r.pathname : null;
  } catch (_) {
    return null;
  }
}

async function cacheFirst(event, req) {
  const cache = await caches.open(ASSETS);
  const hit = await cache.match(req);
  if (hit) return hit;
  try {
    const res = await fetch(req);
    if (res.ok) event.waitUntil(cache.put(req, res.clone()));
    return res;
  } catch (_) {
    return Response.error();
  }
}

async function handlePage(event, req, url) {
  const cache = await caches.open(PAGES);
  const lite = await cache.match(url.pathname);

  // Jaringan tetap berjalan sampai selesai agar salinan Lite selalu diperbarui
  const networkPromise = fetch(req).then((res) => {
    event.waitUntil(storeLite(res.clone(), url));
    return res;
  });

  if (!lite) {
    try { return await networkPromise; } catch (_) { return fallback(url); }
  }

  const timeout = new Promise((resolve) => setTimeout(() => resolve(null), SLOW_MS));
  try {
    const res = await Promise.race([networkPromise, timeout]);
    if (res) return res;
    event.waitUntil(networkPromise.catch(() => {}));
    return withBanner(lite, 'slow');
  } catch (_) {
    return withBanner(lite, 'offline');
  }
}

// Simpan hanya halaman bersih (tanpa query) yang dirender dalam mode Lite
async function storeLite(res, url) {
  if (!res.ok || res.redirected || url.search) return;
  if (!(res.headers.get('content-type') || '').includes('text/html')) return;

  const html = await res.text();
  const mode = html.match(/<html[^>]*\sdata-mode=["']?(lite|normal)/i);
  if (!mode || mode[1].toLowerCase() !== 'lite') return;

  const headers = new Headers({
    'Content-Type': 'text/html; charset=utf-8',
    'x-cached-at': String(Date.now()),
  });
  const cache = await caches.open(PAGES);
  await cache.put(url.pathname, new Response(html, { status: 200, headers }));
}

// Halaman belum tersimpan: pakai Beranda Lite, terakhir offline.html
async function fallback(url) {
  const cache = await caches.open(PAGES);
  const home = await cache.match('/');
  if (home) return withBanner(home, url.pathname.startsWith('/lapor') ? 'lapor' : 'notsaved');
  return (await cache.match(OFFLINE_URL)) || Response.error();
}

async function withBanner(res, kind) {
  const at = Number(res.headers.get('x-cached-at')) || 0;
  const html = await res.text();
  const when = at
    ? new Date(at).toLocaleString('id-ID', {
        timeZone: 'Asia/Makassar', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit',
      }) + ' WITA'
    : 'sebelumnya';

  const text = {
    offline: 'Anda sedang offline. Menampilkan versi Lite dengan data tersimpan pada ' + when + '. Status air mungkin sudah berubah. Tombol aksi (konfirmasi, lapor) baru berfungsi saat ada sinyal.',
    slow: 'Sinyal lemah. Menampilkan versi Lite dengan data tersimpan pada ' + when + '. Data terbaru dimuat di latar belakang.',
    notsaved: 'Halaman ini belum tersimpan untuk offline. Menampilkan Beranda Lite dengan data tersimpan pada ' + when + '.',
    lapor: 'Form lapor butuh sinyal. Menampilkan Beranda Lite dengan data tersimpan pada ' + when + '. Kirim laporan saat sinyal sudah ada.',
  }[kind];
  const reload = kind === 'slow' ? ' <a href="" style="color:#92400e;font-weight:700">Muat ulang</a>' : '';

  const banner =
    '<div style="background:#fef3c7;border:1px solid #f59e0b;color:#92400e;padding:10px 12px;margin:12px;border-radius:10px;font-size:14px">' +
    text + reload + '</div>';

  const out = /<main[^>]*>/i.test(html)
    ? html.replace(/<main[^>]*>/i, (m) => m + banner)
    : html.replace(/<body[^>]*>/i, (m) => m + banner);

  return new Response(out, { status: 200, headers: { 'Content-Type': 'text/html; charset=utf-8' } });
}
