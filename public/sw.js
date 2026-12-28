/* Dealer OS PWA Service Worker — App Shell, POS Page Cache & Runtime Static Cache */
const SW_VERSION = 'dealeros-pwa-v19';
const SHELL_CACHE = SW_VERSION + '-shell';
const PAGES_CACHE = SW_VERSION + '-pages';
const RUNTIME_CACHE = SW_VERSION + '-runtime';

const APP_SHELL_PAGE_PREFIXES = [
  '/home',
  '/mobile',
  '/pos',
  '/sells',
  '/purchases',
  '/expenses',
  '/account',
  '/contacts',
  '/products',
  '/reports',
  '/sell-return',
  '/purchase-return',
];

function isCacheableAppPage(pathname) {
  if (isSensitiveAuthPath(pathname)) return false;
  return APP_SHELL_PAGE_PREFIXES.some(function (prefix) {
    return pathname === prefix || pathname.startsWith(prefix + '/');
  });
}

function isSensitiveAuthPath(pathname) {
  return (
    pathname.startsWith('/login') ||
    pathname.startsWith('/register') ||
    pathname.startsWith('/logout') ||
    pathname.startsWith('/password') ||
    pathname.startsWith('/captcha') ||
    pathname.startsWith('/superadmin') ||
    pathname.startsWith('/2fa')
  );
}

const PRECACHE_URLS = [
  '/offline.html',
  '/manifest.json?v=3',
  '/img/pwa-icon-192.png?v=2',
  '/img/pwa-icon-512.png?v=2',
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

  // HTML page navigations: cache app shells when online, serve cached shell or offline fallback when offline
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request).then(function (res) {
        if (res && res.status === 200 && !res.redirected && isCacheableAppPage(url.pathname)) {
          var copy = res.clone();
          var pathCopy = res.clone();
          caches.open(PAGES_CACHE).then(function (cache) {
            cache.put(request, copy);
            cache.put(new Request(url.origin + url.pathname), pathCopy);
          });
        }
        return res;
      }).catch(function () {
        if (isCacheableAppPage(url.pathname) || url.pathname === '/') {
          return caches.open(PAGES_CACHE).then(function (cache) {
            return cache.match(request).then(function (matched) {
              if (matched) return matched;
              if (url.pathname === '/') {
                return cache.match('/home').then(function (homeMatch) {
                  return homeMatch || cache.match('/pos/create') || caches.match('/offline.html');
                });
              }
              return cache.match(new Request(url.origin + url.pathname)).then(function (pathMatch) {
                return pathMatch || caches.match('/offline.html');
              });
            });
          });
        }
        return caches.match('/offline.html');
      })
    );
    return;
  }

  // Static assets: Stale-While-Revalidate for fast loads + offline support
  if (isStaticAsset(url)) {
    event.respondWith(
      caches.open(RUNTIME_CACHE).then(function (cache) {
        return cache.match(request).then(function (cached) {
          var fetchPromise = fetch(request).then(function (res) {
            if (res && res.status === 200 && !res.redirected) {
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

self.addEventListener('sync', function (event) {
  if (event.tag === 'dealeros-offline-sync') {
    event.waitUntil(
      self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clients) {
        clients.forEach(function (client) {
          client.postMessage({ type: 'TRIGGER_OFFLINE_SYNC' });
        });
      })
    );
  }
});

self.addEventListener('message', function (event) {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
  var msgType = event.data ? event.data.type : '';
  if ((msgType === 'CACHE_POS_ASSETS' || msgType === 'CACHE_APP_ASSETS') && Array.isArray(event.data.urls)) {
    event.waitUntil(
      Promise.all([caches.open(RUNTIME_CACHE), caches.open(PAGES_CACHE)]).then(function (opened) {
        var runtimeCache = opened[0];
        var pagesCache = opened[1];
        return Promise.all(
          event.data.urls.map(function (u) {
            var targetUrl = new URL(u, self.location.origin);
            var isPage = isCacheableAppPage(targetUrl.pathname) && !isStaticAsset(targetUrl);
            var targetCache = isPage ? pagesCache : runtimeCache;
            return targetCache.match(u).then(function (hit) {
              if (hit && !isPage) return hit;
              return fetch(u, { credentials: 'same-origin' }).then(function (r) {
                if (r && r.status === 200 && !r.redirected) {
                  var copy = r.clone();
                  return targetCache.put(u, r).then(function () {
                    if (isPage) {
                      return targetCache.put(new Request(targetUrl.origin + targetUrl.pathname), copy);
                    }
                  });
                }
              }).catch(function () { return null; });
            });
          })
        );
      })
    );
  }
});
