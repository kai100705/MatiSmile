// Site-wide behaviour. Kept in a file (not inline) so the Content-Security-Policy can block inline scripts.
// Forms with data-confirm="..." ask before submitting.
document.addEventListener('submit', e => {
  const msg = e.target.dataset && e.target.dataset.confirm;
  if (msg && !confirm(msg)) e.preventDefault();
});
// Close the account menu when clicking elsewhere or pressing Escape.
document.addEventListener('click', e => {
  document.querySelectorAll('details.menu[open]').forEach(d => { if (!d.contains(e.target)) d.open = false; });
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') document.querySelectorAll('details.menu[open]').forEach(d => { d.open = false; });
});
