(() => {
  const header = document.querySelector('.masthead');
  const root = document.documentElement;
  const topLink = document.querySelector('.to-top');
  const sections = [...document.querySelectorAll('#nav a')].map(link => ({
    link, target: document.querySelector(link.hash)
  }));

  function updateNavigation() {
    const distance = root.scrollHeight - innerHeight;
    const bottom = distance > 0 && scrollY >= distance - 2;
    header.style.setProperty('--read', Math.min(1, Math.max(0, scrollY / Math.max(distance, 1))));
    header.classList.toggle('scrolled', scrollY > 4);
    topLink.hidden = scrollY < innerHeight * 0.7;
    const marker = header.offsetHeight + 36;
    const current = sections.filter(item => bottom || item.target.getBoundingClientRect().top <= marker).pop();
    sections.forEach(item => {
      if (item === current) item.link.setAttribute('aria-current', 'location');
      else item.link.removeAttribute('aria-current');
    });
  }

  function measure() {
    root.style.setProperty('--nav-height', header.offsetHeight + 'px');
    updateNavigation();
  }
  measure();
  window.addEventListener('scroll', updateNavigation, { passive:true });
  window.addEventListener('resize', measure);
  if ('ResizeObserver' in window) new ResizeObserver(measure).observe(document.body);

  const grain = document.querySelector('#grain');
  const variety = document.querySelector('#variety');
  if (grain && variety) {
    const format = new Intl.NumberFormat('id-ID', { maximumFractionDigits:2 });
    function calculate() {
      const kg = grain.valueAsNumber;
      const rate = Number(variety.value);
      document.querySelector('#weight').value = format.format(kg) + ' kg';
      document.querySelector('#rate').textContent = format.format(rate * 100) + '%';
      document.querySelector('#rice').value = format.format(kg * rate) + ' kg';
      grain.setAttribute('aria-valuetext', kg + ' kg');
    }
    grain.addEventListener('input', calculate);
    variety.addEventListener('change', calculate);
    calculate();
    document.querySelector('.mill').hidden = false;
  }

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.filter(entry => entry.isIntersecting).forEach(entry => {
        entry.target.classList.add('arrive');
        observer.unobserve(entry.target);
      });
    });
    document.querySelectorAll('.row, .metrics, .intro').forEach(element => observer.observe(element));
  }
})();
