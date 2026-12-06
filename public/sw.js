/**
 * Blesmart Service Worker — Web Push receiver
 *
 * Scope: / (whole site, served from document root)
 * Responsibilities:
 *   1. Show push notifications when the site is in the background or closed
 *   2. Route notification clicks to the product page
 *   3. Re-subscribe and sync the new subscription to the server when the
 *      browser invalidates the old one (pushsubscriptionchange)
 */

const SW_VERSION = '1.1.0';

// ── Install: take control immediately so push-notification bug fixes
// reach active subscribers without waiting for all tabs to be closed.

self.addEventListener('install', function (event) {
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(clients.claim());
});

// ── Push event ───────────────────────────────────────────────────────────────

self.addEventListener('push', function (event) {
    if (!event.data) return;

    var data;
    try {
        data = event.data.json();
    } catch (e) {
        data = { title: 'Blesmart', body: event.data.text() };
    }

    var title   = data.title  || 'New arrival on Blesmart!';
    var options = {
        body:    data.body   || '',
        icon:    data.icon   || '/assets/blLogo3.png',
        badge:   '/assets/blLogo3.png',
        image:   data.image  || null,
        vibrate: [200, 100, 200],
        tag:     'blesmart-new-product',  // replaces previous notification of the same type
        renotify: true,
        data: {
            url: data.url || '/',
        },
        actions: [
            { action: 'view',    title: '🛒 View Product' },
            { action: 'dismiss', title: 'Dismiss' },
        ],
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

// ── Notification click ───────────────────────────────────────────────────────

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    if (event.action === 'dismiss') return;

    var targetUrl = (event.notification.data && event.notification.data.url)
        ? event.notification.data.url
        : '/';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            // If the site is already open in a tab, navigate that tab
            for (var i = 0; i < clientList.length; i++) {
                var client = clientList[i];
                if ('focus' in client) {
                    client.navigate(targetUrl);
                    return client.focus();
                }
            }
            // Otherwise open a new window
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});

// ── Subscription change ──────────────────────────────────────────────────────
// The browser invalidates push subscriptions periodically.
// When it issues a new one, we must send it to our server.

self.addEventListener('pushsubscriptionchange', function (event) {
    event.waitUntil(
        self.registration.pushManager.subscribe(event.oldSubscription.options)
            .then(function (newSub) {
                var json     = newSub.toJSON();
                var encoding = (self.PushManager && self.PushManager.supportedContentEncodings)
                    ? self.PushManager.supportedContentEncodings[0]
                    : 'aesgcm';

                // POST the refreshed subscription to the server.
                // We don't have the CSRF token in SW context, so we use a
                // simple JSON body — the endpoint is the unique identifier.
                return fetch('/push/subscribe', {
                    method:  'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        endpoint:          json.endpoint,
                        public_key:        json.keys && json.keys.p256dh,
                        auth_token:        json.keys && json.keys.auth,
                        content_encoding:  encoding,
                        _sw_refresh:       true,  // flag so server can skip CSRF
                    }),
                });
            })
    );
});
