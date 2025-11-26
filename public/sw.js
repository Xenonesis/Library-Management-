const CACHE_NAME = 'library-management-v1.0.0';
const urlsToCache = [
  '/',
  '/login',
  '/dashboard',
  '/books',
  '/students',
  '/assignments',
  '/returns',
  '/manifest.json',
  // Add CSS and JS files if they exist
];

// Install Service Worker
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => {
        console.log('Opened cache');
        return cache.addAll(urlsToCache);
      })
  );
});

// Fetch event
self.addEventListener('fetch', (event) => {
  event.respondWith(
    caches.match(event.request)
      .then((response) => {
        // Return cached version or fetch from network
        if (response) {
          return response;
        }
        return fetch(event.request);
      }
    )
  );
});

// Activate event
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName !== CACHE_NAME) {
            console.log('Deleting old cache:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
});

// Background sync for offline functionality
self.addEventListener('sync', (event) => {
  if (event.tag === 'background-sync') {
    event.waitUntil(doBackgroundSync());
  } else if (event.tag === 'offline-form-sync') {
    event.waitUntil(syncOfflineForms());
  }
});

function doBackgroundSync() {
  console.log('Background sync triggered');
  return syncOfflineForms();
}

// Sync offline form submissions
async function syncOfflineForms() {
  try {
    const cache = await caches.open('offline-forms');
    const requests = await cache.keys();
    
    for (const request of requests) {
      try {
        const response = await cache.match(request);
        const formData = await response.json();
        
        // Attempt to submit the form data
        const submitResponse = await fetch(request.url, {
          method: request.method,
          headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(formData)
        });
        
        if (submitResponse.ok) {
          // Remove from cache if successful
          await cache.delete(request);
          console.log('Offline form synced successfully:', request.url);
          
          // Show success notification
          self.registration.showNotification('📤 Data Synced', {
            body: 'Your offline changes have been synchronized',
            icon: '/icons/icon-192x192.png',
            tag: 'sync-success'
          });
        }
      } catch (error) {
        console.error('Failed to sync form:', error);
      }
    }
  } catch (error) {
    console.error('Background sync failed:', error);
  }
}

// Store offline form data
async function storeOfflineForm(request, formData) {
  try {
    const cache = await caches.open('offline-forms');
    const response = new Response(JSON.stringify(formData), {
      headers: { 'Content-Type': 'application/json' }
    });
    await cache.put(request, response);
    
    // Register for background sync
    if ('serviceWorker' in navigator && 'sync' in window.ServiceWorkerRegistration.prototype) {
      const registration = await navigator.serviceWorker.ready;
      await registration.sync.register('offline-form-sync');
    }
    
    console.log('Form data stored for offline sync');
  } catch (error) {
    console.error('Failed to store offline form:', error);
  }
}

// Push notification handling
self.addEventListener('push', (event) => {
  let notificationData = {
    title: 'Library Management',
    body: 'New notification',
    icon: '/icons/icon-192x192.png',
    badge: '/icons/icon-72x72.png',
    data: { url: '/dashboard' }
  };

  if (event.data) {
    try {
      notificationData = { ...notificationData, ...event.data.json() };
    } catch (e) {
      notificationData.body = event.data.text();
    }
  }

  const options = {
    body: notificationData.body,
    icon: notificationData.icon,
    badge: notificationData.badge,
    vibrate: [200, 100, 200],
    data: notificationData.data,
    requireInteraction: true,
    actions: [
      {
        action: 'view',
        title: 'View Details',
        icon: '/icons/icon-96x96.png'
      },
      {
        action: 'dismiss',
        title: 'Dismiss',
        icon: '/icons/icon-96x96.png'
      }
    ],
    tag: notificationData.data?.type || 'general'
  };

  event.waitUntil(
    self.registration.showNotification(notificationData.title, options)
  );
});

// Notification click handling
self.addEventListener('notificationclick', (event) => {
  event.notification.close();

  if (event.action === 'explore') {
    event.waitUntil(
      clients.openWindow('/dashboard')
    );
  }
});