(() => {
  const root = document.documentElement;
  const theme = document.querySelector('[data-theme-toggle-btn]');
  function updateLabel() {
    theme.querySelector('span').textContent = root.dataset.theme === 'light' ? 'Mode gelap' : 'Mode terang';
  }
  updateLabel();
  theme.onclick = () => {
    const next = root.dataset.theme === 'light' ? 'dark' : 'light';
    root.dataset.theme = next;
    try { localStorage.setItem('eleuit-theme', next); } catch {}
    updateLabel();
    window.dispatchEvent(new CustomEvent('eleuit-theme-change', { detail: next }));
  };
  const open = document.querySelector('#open-nav');
  const close = document.querySelector('#close-nav');
  const overlay = document.querySelector('.backdrop');
  const menu = document.querySelector('#side');
  const small = matchMedia('(max-width: 980px)');
  function drawer(show) {
    const active = small.matches && show;
    root.classList.toggle('drawer', active);
    open.setAttribute('aria-expanded', String(active));
    overlay.hidden = !active;
    document.querySelector('.workspace').inert = active;
    document.querySelector('.mobile-head').inert = active;
    if (active) close.focus();
    else if (small.matches) open.focus();
  }
  open.onclick = () => drawer(true);
  overlay.onclick = close.onclick = () => drawer(false);
  small.onchange = () => drawer(false);
  document.addEventListener('keydown', event => {
    if (!root.classList.contains('drawer')) return;
    if (event.key === 'Escape') drawer(false);
    if (event.key === 'Tab') {
      const items = menu.querySelectorAll('button, a, select');
      const first = items[0], last = items[items.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault(); last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault(); first.focus();
      }
    }
  });
})();
