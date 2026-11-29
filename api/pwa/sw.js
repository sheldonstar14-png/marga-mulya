// 12x: fitur offline dihapus. Berkas ini tetap ada supaya HP yang pernah memasang versi lama
// otomatis menghapus salinan halaman dan melepas service worker-nya sendiri.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', e => {
  e.waitUntil((async () => {
    const kunci = await caches.keys();
    await Promise.all(kunci.map(k => caches.delete(k)));
    await self.registration.unregister();
    const jendela = await self.clients.matchAll({ type: 'window' });
    jendela.forEach(c => c.navigate(c.url));
  })());
});
