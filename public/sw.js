const CACHE = 'sikesra-v1';
const PRECACHE = ['./','./offline.html'];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(CACHE).then(c => c.addAll(PRECACHE)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(keys =>
    Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))
  ).then(() => self.clients.claim()));
});

self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET' || !req.url.startsWith('http')) return;

  // Static assets — cache first
  const isStatic = ['style','script','image','font'].includes(req.destination);
  if (isStatic) {
    e.respondWith(caches.match(req).then(hit => hit || fetch(req).then(res => {
      if (res && res.status === 200) {
        const clone = res.clone();
        caches.open(CACHE).then(c => c.put(req, clone));
      }
      return res;
    })));
    return;
  }

  // HTML — network first, fallback offline
  e.respondWith(fetch(req)
    .then(res => { if (res.status===200){ const cl=res.clone(); caches.open(CACHE).then(c=>c.put(req,cl)); } return res; })
    .catch(() => caches.match(req).then(h => h || caches.match('./offline.html')))
  );
});
