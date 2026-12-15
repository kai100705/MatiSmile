const map = L.map('map').setView([6.9553, 126.2169], 13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const list = document.getElementById('list'), q = document.getElementById('q'), info = document.getElementById('route-info');
let clinics = [], markers = {}, me = null, route = null;

const dist = (a, b, c, d) => {
  const r = Math.PI / 180, x = (c - a) * r, y = (d - b) * r;
  const h = Math.sin(x / 2) ** 2 + Math.cos(a * r) * Math.cos(c * r) * Math.sin(y / 2) ** 2;
  return 12742 * Math.asin(Math.sqrt(h));
};

function render() {
  const t = q.value.toLowerCase();
  const rows = clinics.filter(c => (c.name + ' ' + c.address).toLowerCase().includes(t));
  if (me) rows.sort((a, b) => a.dist - b.dist);
  list.innerHTML = rows.map(c => `<article class="clinic" data-id="${c.id}">
    <h3>${esc(c.name)}</h3><p class="muted">${esc(c.address)}</p>
    <div class="chips"><span>${esc(c.opens)} to ${esc(c.closes)}</span>${c.from_price ? '<span>from &#8369;' + esc(c.from_price) + '</span>' : ''}${c.rating ? '<span>' + esc(c.rating) + '/5 rating</span>' : ''}${c.dist != null ? '<span>' + c.dist.toFixed(1) + ' km away</span>' : ''}</div>
    <div class="row"><button class="btn ghost sm" type="button" data-go="1">Directions</button><a class="btn sm" href="index.php?r=booking/create&clinic=${c.id}">Book</a></div></article>`).join('') || '<p>No clinics match your search.</p>';
}

async function go(c) {
  if (!me) { info.textContent = 'Tap "Find clinics near me" first so we know where you are.'; return; }
  info.textContent = 'Finding the route...';
  try {
    const r = await fetch(`https://router.project-osrm.org/route/v1/driving/${me[1]},${me[0]};${c.longitude},${c.latitude}?overview=full&geometries=geojson`);
    const j = await r.json();
    if (!j.routes || !j.routes.length) throw 0;
    const rt = j.routes[0];
    if (route) map.removeLayer(route);
    route = L.geoJSON(rt.geometry, { style: { color: '#1E78D2', weight: 5 } }).addTo(map);
    map.fitBounds(route.getBounds(), { padding: [30, 30] });
    info.textContent = `${c.name}: ${(rt.distance / 1000).toFixed(1)} km, about ${Math.round(rt.duration / 60)} min by car.`;
  } catch { info.textContent = 'Could not get directions right now. Try again in a moment.'; }
}

fetch('index.php?r=clinic/api').then(r => r.json()).then(d => {
  clinics = d;
  d.forEach(c => { markers[c.id] = L.marker([c.latitude, c.longitude]).addTo(map).bindPopup(`<b>${esc(c.name)}</b><br>${esc(c.address)}<br><a href="index.php?r=booking/create&clinic=${c.id}">Book here</a>`); });
  if (d.length) map.fitBounds(d.map(c => [c.latitude, c.longitude]), { padding: [40, 40], maxZoom: 15 });
  render();
}).catch(() => { list.textContent = 'Could not load clinics. Check that the database is running.'; });

q.oninput = render;
list.onclick = e => {
  const art = e.target.closest('.clinic');
  if (!art || e.target.closest('a')) return;
  const c = clinics.find(x => x.id == art.dataset.id);
  if (e.target.closest('[data-go]')) return go(c);
  map.flyTo([c.latitude, c.longitude], 16);
  markers[c.id].openPopup();
};

document.getElementById('locate').onclick = () => {
  if (!navigator.geolocation) { info.textContent = 'Your browser does not support location.'; return; }
  info.textContent = 'Getting your location...';
  navigator.geolocation.getCurrentPosition(p => {
    me = [p.coords.latitude, p.coords.longitude];
    L.circleMarker(me, { radius: 8, color: '#0F4C9A', fillColor: '#1E78D2', fillOpacity: 1 }).addTo(map).bindPopup('You are here');
    clinics.forEach(c => { c.dist = dist(me[0], me[1], c.latitude, c.longitude); });
    render();
    map.flyTo(me, 14);
    info.textContent = 'Clinics are sorted from nearest to farthest.';
  }, () => { info.textContent = 'Location is blocked. Allow location access in your browser and try again.'; }, { enableHighAccuracy: true, timeout: 10000 });
};
