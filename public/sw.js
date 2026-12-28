/* Dealer OS PWA Service Worker — App Shell, POS Page Cache & Runtime Static Cache */
const SW_VERSION = 'dealeros-pwa-v1';
const SHELL_CACHE = SW_VERSION + '-shell';
const PAGES_CACHE = SW_VERSION + '-pages';
const RUNTIME_CACHE = SW_VERSION + '-runtime';

const PRECACHE_URLS = [
  '/offline.html',
  '/manifest.json?v=1',
  '/img/pwa-icon-192.png?v=1',
  '/img/pwa-icon-512.png?v=1',
  '/img/default.png',
  '/audio/success.ogg',
  '/audio/error.ogg',
  '/audio/warning.ogg'
];

self.addEventListener('install', function (event) {
  event.waitUntil(
    caches.open(SHELL_CACHE).then(function (cache) {
      return Promise.all(
        PRECACHE_URLS.map(function (url) {
          return cache.add(new Request(url, { cache: 'reload' })).catch(function () { return null; });
        })
      );
    }).then(function () {
      return self.skipWaiting();
    })
  );
});

self.addEventListener('activate', function (event) {
  var keep = [SHELL_CACHE, PAGES_CACHE, RUNTIME_CACHE];
  event.waitUntil(
    caches.keys().then(function (keys) {
      return Promise.all(
        keys.map(function (key) {
          if (keep.indexOf(key) === -1) {
            return caches.delete(key);
          }
        })
      );
    }).then(function () {
      return self.clients.claim();
    })
  );
});

function isStaticAsset(url) {
  var p = url.pathname;
  return (
    p.startsWith('/css/') ||
    p.startsWith('/js/') ||
    p.startsWith('/fonts/') ||
    p.startsWith('/AdminLTE/') ||
    p.startsWith('/img/') ||
    p.startsWith('/images/') ||
    p.startsWith('/uploads/img/') ||
    p.startsWith('/audio/') ||
    p.startsWith('/modules/') ||
    p === '/manifest.json' ||
    p === '/favicon.ico'
  );
}

function isPosShellPath(pathname) {
  return pathname === '/pos/create';
}

function isSensitiveAuthPath(pathname) {
  return (
    pathname.startsWith('/login') ||
    pathname.startsWith('/register') ||
    pathname.startsWith('/logout') ||
    pathname.startsWith('/password') ||
    pathname.startsWith('/captcha')
  );
}

self.addEventListener('fetch', function (event) {
  var request = event.request;
  if (request.method !== 'GET') {
    return;
  }

  var url = new URL(request.url);

  // Cache Google Fonts stylesheets and font files stale-while-revalidate
  if (url.origin === 'https://fonts.googleapis.com' || url.origin === 'https://fonts.gstatic.com') {
    event.respondWith(
      caches.open(RUNTIME_CACHE).then(function (cache) {
        return cache.match(request).then(function (cached) {
          var net = fetch(request).then(function (res) {
            if (res && (res.ok || res.type === 'opaque')) {
              cache.put(request, res.clone());
            }
            return res;
          }).catch(function () { return cached; });
          return cached || net;
        });
      })
    );
    return;
  }

  if (url.origin !== self.location.origin) {
    return;
  }

  if (isSensitiveAuthPath(url.pathname)) {
    return;
  }

  // HTML page navigations: cache /pos/create shell when online, serve offline fallback when offline
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request).then(function (res) {
        if (res && res.status === 200 && !res.redirected && isPosShellPath(url.pathname)) {
          var copy = res.clone();
          caches.open(PAGES_CACHE).then(function (cache) {
            cache.put(request, copy);
            cache.put(new Request('/pos/create'), res.clone());
          });
        }
        return res;
      }).catch(function () {
        if (isPosShellPath(url.pathname)) {
          return caches.open(PAGES_CACHE).then(function (cache) {
            return cache.match(request).then(function (matched) {
              return matched || cache.match('/pos/create') || caches.match('/offline.html');
            });
          });
        }
        return caches.match('/offline.html');
      })
    );
    return;
  }

  // Static assets: Stale-While-Revalidate for fast POS loads + offline support
  if (isStaticAsset(url)) {
    event.respondWith(
      caches.open(RUNTIME_CACHE).then(function (cache) {
        return cache.match(request).then(function (cached) {
          var fetchPromise = fetch(request).then(function (res) {
            if (res && res.status === 200) {
              cache.put(request, res.clone());
            }
            return res;
          }).catch(function () { return cached; });
          return cached || fetchPromise;
        });
      })
    );
    return;
  }
});

self.addEventListener('message', function (event) {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
  if (event.data && event.data.type === 'CACHE_POS_ASSETS' && Array.isArray(event.data.urls)) {
    event.waitUntil(
      caches.open(RUNTIME_CACHE).then(function (cache) {
        return Promise.all(
          event.data.urls.map(function (u) {
            return cache.match(u).then(function (hit) {
              if (hit) return hit;
              return fetch(u, { credentials: 'same-origin' }).then(function (r) {
                if (r && r.status === 200) return cache.put(u, r);
              }).catch(function () { return null; });
            });
          })
        );
      })
    );
  }
});
