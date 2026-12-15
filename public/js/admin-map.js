const lat = document.getElementById('latitude'), lng = document.getElementById('longitude'), st = document.getElementById('geostatus');
const map = L.map('pick').setView([+lat.value, +lng.value], 15);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
const mk = L.marker([+lat.value, +lng.value], { draggable: true }).addTo(map);
const set = (a, b) => { lat.value = (+a).toFixed(7); lng.value = (+b).toFixed(7); mk.setLatLng([a, b]); };
map.on('click', e => set(e.latlng.lat, e.latlng.lng));
mk.on('dragend', () => { const p = mk.getLatLng(); set(p.lat, p.lng); });
lat.onchange = lng.onchange = () => { set(+lat.value, +lng.value); map.setView(mk.getLatLng()); };
document.getElementById('geo').onclick = async () => {
  const a = document.getElementById('address').value.trim();
  if (!a) { st.textContent = 'Type the address first.'; return; }
  st.textContent = 'Searching...';
  try {
    const r = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ph&q=' + encodeURIComponent(a + ', Mati City, Davao Oriental'));
    const j = await r.json();
    if (j[0]) { set(+j[0].lat, +j[0].lon); map.setView([+j[0].lat, +j[0].lon], 17); st.textContent = 'Pin placed. Drag it if it is off.'; }
    else st.textContent = 'Address not found. Click the map to place the pin.';
  } catch { st.textContent = 'Search failed. Click the map to place the pin.'; }
};
