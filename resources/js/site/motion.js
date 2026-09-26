// Scroll reveal + animated counters.
export const prefersReducedMotion = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

export function initReveal() {
  const all = [...document.querySelectorAll('[data-reveal]')];
  if (!('IntersectionObserver' in window) || prefersReducedMotion()) {
    all.forEach((el) => el.removeAttribute('data-reveal'));
    return;
  }

  // Content already on screen is never hidden; only below-the-fold items animate in.
  const items = all.filter((el) => {
    if (el.getBoundingClientRect().top < window.innerHeight) { el.removeAttribute('data-reveal'); return false; }
    return true;
  });
  // Hiding is enabled only now that JS is running, so a failed script never leaves the page blank.
  document.documentElement.classList.add('js');

  // Once revealed, drop the reveal hooks so hover/filter transitions run at their own speed.
  const cleanup = (el) => {
    el.addEventListener('transitionend', function done(e) {
      if (e.target !== el) return;
      el.removeAttribute('data-reveal');
      el.classList.remove('is-visible');
      el.style.removeProperty('--reveal-delay');
      el.removeEventListener('transitionend', done);
    });
  };

  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      if (el.dataset.delay) el.style.setProperty('--reveal-delay', `${el.dataset.delay}ms`);
      el.classList.add('is-visible');
      cleanup(el);
      io.unobserve(el);
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

  items.forEach((el) => io.observe(el));
}

export function initCounters() {
  const counters = document.querySelectorAll('[data-counter]');
  if (!counters.length || prefersReducedMotion() || !('IntersectionObserver' in window)) return;

  const animate = (el) => {
    const target = Number(el.dataset.counter);
    const duration = 1400;
    const start = performance.now();
    const tick = (now) => {
      const p = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased);
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      animate(e.target);
      io.unobserve(e.target);
    });
  }, { threshold: 0.6 });

  counters.forEach((el) => {
    el.textContent = '0';
    io.observe(el);
  });
}
