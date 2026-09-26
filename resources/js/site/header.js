// Sticky header: compact on scroll + highlight the section in view.
export function initHeader() {
  const header = document.querySelector('[data-header]');
  if (!header) return;

  let ticking = false;
  const update = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 24);
    ticking = false;
  };
  window.addEventListener('scroll', () => {
    if (!ticking) { requestAnimationFrame(update); ticking = true; }
  }, { passive: true });
  update();

  const links = [...header.querySelectorAll('.nav-link[href^="#"]')];
  const sections = links
    .map((a) => document.getElementById(a.hash.slice(1)))
    .filter(Boolean);
  if (!sections.length) return;

  const setActive = (id) => links.forEach((a) => {
    if (a.hash === `#${id}`) a.setAttribute('aria-current', 'true');
    else a.removeAttribute('aria-current');
  });

  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => e.isIntersecting && setActive(e.target.id));
  }, { rootMargin: '-45% 0px -50% 0px' });
  sections.forEach((s) => io.observe(s));
}

// Hide the floating WhatsApp button while the footer (which has its own CTA) is visible.
export function initFloatingWhatsApp() {
  const btn = document.querySelector('[data-wa-float]');
  const footer = document.querySelector('footer');
  if (!btn || !footer) return;
  new IntersectionObserver(([e]) => {
    btn.classList.toggle('opacity-0', e.isIntersecting);
    btn.classList.toggle('pointer-events-none', e.isIntersecting);
    btn.toggleAttribute('inert', e.isIntersecting);
  }, { rootMargin: '0px 0px -80px 0px' }).observe(footer);
}
