// What's new: remember, per person and per browser, the newest entry date they've seen.
async function whatsNewKey() {
  try { const me = await (await fetch('/api/me')).json(); return 'c64-new-seen-' + (me.name || 'guest'); } catch (e) { return 'c64-new-seen-guest'; }
}
async function whatsNewSeen() {
  try { return localStorage.getItem(await whatsNewKey()) || ''; } catch (e) { return ''; }
}
async function whatsNewMarkSeen(items) {
  if (!items.length) return;
  try { localStorage.setItem(await whatsNewKey(), items[0].date); } catch (e) {}
}
// A "What's new (3)" count on any element with data-whats-new.
(async () => {
  const slots = document.querySelectorAll('[data-whats-new]');
  if (!slots.length) return;
  const items = await (await fetch('/api/whats-new')).json();
  const seen = await whatsNewSeen();
  const n = items.filter(i => i.date > seen).length;
  slots.forEach(s => { s.textContent = n ? `What’s new (${n})` : 'What’s new'; });
})();
