// Mobile navigation drawer.
export function initMenu() {
  const menu = document.querySelector('[data-menu]');
  const openBtn = document.querySelector('[data-menu-open]');
  if (!menu || !openBtn) return;

  const panel = menu.querySelector('.menu-panel');
  const focusables = () => [...panel.querySelectorAll('a[href], button:not([disabled])')];
  menu.querySelectorAll('.mobile-link').forEach((link, i) => {
    link.style.transitionDelay = `${60 + i * 30}ms`;
  });
  menu.setAttribute('inert', '');

  const open = () => {
    menu.removeAttribute('inert');
    menu.classList.add('is-open');
    openBtn.setAttribute('aria-expanded', 'true');
    document.body.classList.add('is-locked');
    requestAnimationFrame(() => menu.querySelector('[data-menu-close]:not(.menu-backdrop)')?.focus());
  };

  const close = ({ restoreFocus = true } = {}) => {
    if (!menu.classList.contains('is-open')) return;
    menu.classList.remove('is-open');
    menu.setAttribute('inert', '');
    openBtn.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('is-locked');
    if (restoreFocus) openBtn.focus();
  };

  openBtn.addEventListener('click', open);
  menu.querySelectorAll('[data-menu-close]').forEach((el) => el.addEventListener('click', () => close()));
  menu.querySelectorAll('[data-menu-link]').forEach((el) => el.addEventListener('click', () => close({ restoreFocus: false })));

  menu.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') close();
    if (e.key !== 'Tab') return;
    // Keep focus inside the drawer
    const items = focusables();
    const first = items[0];
    const last = items[items.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });

  // Close if the viewport grows past the desktop breakpoint while open.
  matchMedia('(min-width: 75rem)').addEventListener('change', (e) => e.matches && close({ restoreFocus: false }));
}
