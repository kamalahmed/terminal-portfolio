/* Hafezi Quran PWA service worker.
 *
 * The build (scripts/stamp-sw.mjs) fills in BUILD and PRECACHE below: the cache name carries the
 * app version plus a hash of every shipped file, so each deploy gets its own cache and the old
 * ones are deleted on activate. Pages and the manifest are fetched network-first (cache only when
 * offline); everything else is served from the precache, cache-first.
 */
const BUILD = '0.3.2-700a493372';
const PRECACHE = '["assets/index-BKDtNLrn.js","assets/index-DReXK0Qu.css","data/hafezi_data.json","data/meaning/001.wbw","data/meaning/002.wbw","data/meaning/003.wbw","data/meaning/004.wbw","data/meaning/005.wbw","data/meaning/006.wbw","data/meaning/007.wbw","data/meaning/008.wbw","data/meaning/009.wbw","data/meaning/010.wbw","data/meaning/011.wbw","data/meaning/012.wbw","data/meaning/013.wbw","data/meaning/014.wbw","data/meaning/015.wbw","data/meaning/016.wbw","data/meaning/017.wbw","data/meaning/018.wbw","data/meaning/019.wbw","data/meaning/020.wbw","data/meaning/021.wbw","data/meaning/022.wbw","data/meaning/023.wbw","data/meaning/024.wbw","data/meaning/025.wbw","data/meaning/026.wbw","data/meaning/027.wbw","data/meaning/028.wbw","data/meaning/029.wbw","data/meaning/030.wbw","data/meaning/031.wbw","data/meaning/032.wbw","data/meaning/033.wbw","data/meaning/034.wbw","data/meaning/035.wbw","data/meaning/036.wbw","data/meaning/037.wbw","data/meaning/038.wbw","data/meaning/039.wbw","data/meaning/040.wbw","data/meaning/041.wbw","data/meaning/042.wbw","data/meaning/043.wbw","data/meaning/044.wbw","data/meaning/045.wbw","data/meaning/046.wbw","data/meaning/047.wbw","data/meaning/048.wbw","data/meaning/049.wbw","data/meaning/050.wbw","data/meaning/051.wbw","data/meaning/052.wbw","data/meaning/053.wbw","data/meaning/054.wbw","data/meaning/055.wbw","data/meaning/056.wbw","data/meaning/057.wbw","data/meaning/058.wbw","data/meaning/059.wbw","data/meaning/060.wbw","data/meaning/061.wbw","data/meaning/062.wbw","data/meaning/063.wbw","data/meaning/064.wbw","data/meaning/065.wbw","data/meaning/066.wbw","data/meaning/067.wbw","data/meaning/068.wbw","data/meaning/069.wbw","data/meaning/070.wbw","data/meaning/071.wbw","data/meaning/072.wbw","data/meaning/073.wbw","data/meaning/074.wbw","data/meaning/075.wbw","data/meaning/076.wbw","data/meaning/077.wbw","data/meaning/078.wbw","data/meaning/079.wbw","data/meaning/080.wbw","data/meaning/081.wbw","data/meaning/082.wbw","data/meaning/083.wbw","data/meaning/084.wbw","data/meaning/085.wbw","data/meaning/086.wbw","data/meaning/087.wbw","data/meaning/088.wbw","data/meaning/089.wbw","data/meaning/090.wbw","data/meaning/091.wbw","data/meaning/092.wbw","data/meaning/093.wbw","data/meaning/094.wbw","data/meaning/095.wbw","data/meaning/096.wbw","data/meaning/097.wbw","data/meaning/098.wbw","data/meaning/099.wbw","data/meaning/100.wbw","data/meaning/101.wbw","data/meaning/102.wbw","data/meaning/103.wbw","data/meaning/104.wbw","data/meaning/105.wbw","data/meaning/106.wbw","data/meaning/107.wbw","data/meaning/108.wbw","data/meaning/109.wbw","data/meaning/110.wbw","data/meaning/111.wbw","data/meaning/112.wbw","data/meaning/113.wbw","data/meaning/114.wbw","data/mutashabihat.json","data/sign_offsets.tsv","fonts/meaning_bengali.ttf","fonts/meaning_naskh.ttf","fonts/quran_text.ttf","icons/apple-touch-icon.png","icons/icon-192.png","icons/icon-512.png","icons/icon-maskable-512.png","icons/icon.svg","index.html","manifest.webmanifest","sounds/page_settle.wav","sounds/page_tick.wav","sounds/page_turn_1.wav","sounds/page_turn_2.wav","sounds/page_turn_3.wav","sounds/page_turn_4.wav","sounds/page_turn_5.wav","sounds/page_turn_6.wav"]';
const CACHE = `hafezi-pwa-${BUILD}`;
const SCOPE = new URL(self.registration.scope);
const BASE = SCOPE.pathname; // e.g. /pwa/quran/
const SHELL = BASE + 'index.html';
const NETWORK_TIMEOUT_MS = 4000;

function list() {
  return JSON.parse(PRECACHE).map((p) => BASE + p);
}

// Needed for the app to start at all: the page, the bundle, the text data and the fonts.
function isCritical(url) {
  const rel = url.slice(BASE.length);
  return rel === 'index.html' || rel === 'manifest.webmanifest' || rel.startsWith('assets/')
    || rel.startsWith('fonts/') || rel.startsWith('icons/') || rel === 'data/hafezi_data.json'
    || rel === 'data/sign_offsets.tsv' || rel === 'data/mutashabihat.json';
}

self.addEventListener('install', (event) => {
  event.waitUntil((async () => {
    const cache = await caches.open(CACHE);
    const urls = list();
    const fetchInto = async (u) => {
      const res = await fetch(new Request(u, { cache: 'reload' }));
      if (!res.ok) throw new Error(`${u}: ${res.status}`);
      await cache.put(u, res);
    };
    // The shell must be complete or the install fails (and is retried on the next visit).
    await Promise.all(urls.filter(isCritical).map(fetchInto));
    // Meaning files and sounds: fetched in small batches; a miss is filled in on demand later.
    const rest = urls.filter((u) => !isCritical(u));
    for (let i = 0; i < rest.length; i += 8) {
      await Promise.all(rest.slice(i, i + 8).map((u) => fetchInto(u).catch(() => {})));
    }
    await self.skipWaiting();
  })());
});

self.addEventListener('activate', (event) => {
  event.waitUntil((async () => {
    const keys = await caches.keys();
    await Promise.all(keys.filter((k) => k.startsWith('hafezi-pwa-') && k !== CACHE).map((k) => caches.delete(k)));
    await self.clients.claim();
  })());
});

async function networkFirst(request, fallbackUrl) {
  const cache = await caches.open(CACHE);
  try {
    const res = await Promise.race([
      fetch(request, { cache: 'no-cache' }),
      new Promise((_, rej) => setTimeout(() => rej(new Error('timeout')), NETWORK_TIMEOUT_MS)),
    ]);
    if (res.ok) {
      cache.put(fallbackUrl || request, res.clone());
      return res;
    }
    throw new Error(`status ${res.status}`);
  } catch (err) {
    const hit = await cache.match(fallbackUrl || request, { ignoreSearch: true });
    if (hit) return hit;
    throw err;
  }
}

async function cacheFirst(request) {
  const cache = await caches.open(CACHE);
  const hit = await cache.match(request, { ignoreSearch: true });
  if (hit) return hit;
  const res = await fetch(request);
  if (res.ok) cache.put(request, res.clone());
  return res;
}

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== location.origin || !url.pathname.startsWith(BASE)) return;
  if (req.mode === 'navigate' || url.pathname === SHELL || url.pathname === BASE) {
    event.respondWith(networkFirst(req, SHELL));
  } else if (url.pathname === BASE + 'manifest.webmanifest') {
    event.respondWith(networkFirst(req));
  } else {
    event.respondWith(cacheFirst(req));
  }
});
