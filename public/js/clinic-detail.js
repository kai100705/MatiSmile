const mapElement = document.getElementById('clinic-map');
const latitude = Number(mapElement.dataset.lat);
const longitude = Number(mapElement.dataset.lng);
const map = L.map(mapElement).setView([latitude, longitude], 16);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

L.marker([latitude, longitude]).addTo(map);
