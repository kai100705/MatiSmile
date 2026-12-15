const f = document.getElementById('bookform'), msg = document.getElementById('slotmsg');
const fmt = t => { const [h, m] = t.split(':'); return `${h % 12 || 12}:${m} ${h < 12 ? 'AM' : 'PM'}`; };
// The preferred time of day comes from the ms_pref_time cookie (set on the Session & cookies page).
const pick = (slots, pref) => (pref === 'morning' ? slots.find(t => +t.split(':')[0] < 12) : pref === 'afternoon' ? slots.find(t => +t.split(':')[0] >= 12) : null) || slots[0];
async function load() {
  f.time.innerHTML = ''; f.querySelector('button').disabled = true;
  if (!f.service.value || !f.date.value) return;
  msg.textContent = 'Checking open times...';
  try {
    const r = await fetch(`index.php?r=booking/slots&clinic=${f.dataset.clinic}&service=${f.service.value}&date=${f.date.value}`);
    const s = await r.json();
    f.time.innerHTML = s.map(t => `<option value="${t}">${fmt(t)}</option>`).join('');
    if (s.length) f.time.value = pick(s, f.dataset.pref);
    f.querySelector('button').disabled = !s.length;
    msg.textContent = s.length ? `${s.length} open time${s.length > 1 ? 's' : ''} on this date.` : 'No open times on this date. Pick another day.';
  } catch { msg.textContent = 'Could not load times. Try again.'; }
}
f.service.onchange = f.date.onchange = load;
load();
