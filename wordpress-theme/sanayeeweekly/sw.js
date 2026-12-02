const CACHE='sanayeeweekly-static-v1';
self.addEventListener('install',e=>self.skipWaiting());
self.addEventListener('activate',e=>e.waitUntil(self.clients.claim()));
self.addEventListener('fetch',e=>{
  const u=new URL(e.request.url);
  if(e.request.method!=='GET'||u.origin!==self.location.origin||u.pathname.includes('/wp-admin')||u.pathname.includes('wp-login'))return;
  if(/\.(css|js|svg|png|jpg|jpeg|webp|woff2?)$/i.test(u.pathname)){
    e.respondWith(caches.match(e.request).then(cached=>cached||fetch(e.request).then(resp=>{const copy=resp.clone();caches.open(CACHE).then(c=>c.put(e.request,copy));return resp;})));
  }
});
