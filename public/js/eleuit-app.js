const page = document.documentElement;
const theme = document.querySelector('.theme');
if (theme) {
  function syncTheme() {
    const dark = page.dataset.theme === 'dark';
    const label = dark ? 'Ubah ke mode terang' : 'Ubah ke mode gelap';
    theme.setAttribute('aria-label', label);
    theme.setAttribute('title', label);
    theme.setAttribute('aria-pressed', String(dark));
  }
  syncTheme();
  theme.onclick = () => {
    page.dataset.theme = page.dataset.theme === 'dark' ? 'light' : 'dark';
    try { localStorage.setItem('eleuit-theme', page.dataset.theme); } catch {}
    syncTheme();
  };
}
const menu = document.querySelector('#menu');
const nav = document.querySelector('#nav');
if (menu) {
  function setMenu(open) {
    menu.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('open', open);
  }
  menu.onclick = () => setMenu(!nav.classList.contains('open'));
  document.addEventListener('click', event => {
    if (!menu.contains(event.target)) setMenu(false);
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && nav.classList.contains('open')) {
      setMenu(false);
      menu.focus();
    }
  });
}
const tabs = document.querySelectorAll('[data-panel]');
tabs.forEach(button => {
  const panel = document.getElementById(button.dataset.panel);
  button.setAttribute('aria-controls',panel.id);
  button.onclick = () => tabs.forEach(tab => {
    tab.setAttribute('aria-pressed', String(tab === button));
    document.getElementById(tab.dataset.panel).hidden = tab !== button;
  });
});
const reveal = document.querySelector('#reveal');
if (reveal) {
  const field = document.querySelector('#password');
  reveal.onclick = () => {
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    const label = show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
    reveal.setAttribute('aria-pressed', String(show));
    reveal.setAttribute('aria-label', label);
    reveal.setAttribute('title', label);
  };
  document.querySelectorAll('[data-demo]').forEach(button => {
    button.onclick = () => {
      document.querySelector('#email').value = button.dataset.demo + '@lumbung.desa.id';
      field.value = 'password';
      field.form.querySelector('[type="submit"]').focus();
    };
  });
}
