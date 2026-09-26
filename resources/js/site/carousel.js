// Accessible, RTL-aware carousel built on native scroll-snap (touch swipe for free).
import { prefersReducedMotion } from './motion.js';

const isRTL = () => document.documentElement.dir !== 'ltr';

const AUTOPLAY_MS = 5500;

export function initCarousel(root) {
  const track = root.querySelector('[data-carousel-track]');
  const slides = [...track.children];
  const section = root.closest('section');
  const prevBtn = section.querySelector('[data-carousel-prev]');
  const nextBtn = section.querySelector('[data-carousel-next]');
  const dotsWrap = root.querySelector('[data-carousel-dots]');
  const reduced = prefersReducedMotion();
  // Translated labels are rendered by Blade as data attributes, e.g. data-label-go-to="Go to testimonial {n}"
  const t = (key, vars = {}) => (root.dataset[key] || '').replace(/\{(\w+)\}/g, (_, k) => vars[k] ?? '');

  let index = 0;
  let timer = null;
  let userPaused = reduced;   // explicit pause via the button (or reduced motion)
  let hoverPaused = false;    // pointer over / focus inside
  let dots = [];

  const perView = () => Math.max(1, Math.round(track.clientWidth / slides[0].offsetWidth));
  const positions = () => slides.length - perView() + 1;
  const step = () => slides[0].offsetWidth;
  const direction = () => (isRTL() ? -1 : 1);

  const goTo = (i, smooth = true) => {
    const count = positions();
    index = (i + count) % count;
    track.scrollTo({ left: index * step() * direction(), behavior: smooth && !reduced ? 'smooth' : 'auto' });
    render();
  };

  const render = () => {
    dots.forEach((d, i) => d.setAttribute('aria-current', String(i === index)));
    slides.forEach((s, i) => {
      s.setAttribute('aria-label', t('labelSlide', { n: i + 1, total: slides.length }));
    });
  };

  // Dots + play/pause toggle ---------------------------------------------------
  const playBtn = document.createElement('button');
  playBtn.type = 'button';
  playBtn.className = 'ms-2 grid size-11 place-items-center rounded-full text-ink/70 hover:bg-white hover:text-brand-700';

  const buildDots = () => {
    dotsWrap.replaceChildren();
    const list = document.createElement('div');
    list.className = 'flex items-center';
    dots = Array.from({ length: positions() }, (_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'carousel-dot';
      b.setAttribute('aria-controls', track.id);
      b.setAttribute('aria-label', t('labelGoTo', { n: i + 1 }));
      b.innerHTML = '<span></span>';
      b.addEventListener('click', () => { goTo(i); restart(); });
      list.append(b);
      return b;
    });
    dotsWrap.append(list);
    if (!reduced) dotsWrap.append(playBtn);
    index = Math.min(index, positions() - 1);
    renderPlayBtn();
    render();
  };

  const renderPlayBtn = () => {
    playBtn.setAttribute('aria-label', t(userPaused ? 'labelPlay' : 'labelPause'));
    playBtn.innerHTML = userPaused
      ? '<svg class="i size-5" aria-hidden="true" viewBox="0 0 24 24"><path d="M7 5v14l11-7z" fill="currentColor" stroke="none"/></svg>'
      : '<svg class="i size-5" aria-hidden="true" viewBox="0 0 24 24"><path d="M8 5v14M16 5v14"/></svg>';
  };

  // Autoplay ------------------------------------------------------------------------
  const stop = () => { clearInterval(timer); timer = null; };
  const start = () => {
    stop();
    if (userPaused || hoverPaused || document.hidden) return;
    timer = setInterval(() => goTo(index + 1), AUTOPLAY_MS);
  };
  const restart = () => start();

  playBtn.addEventListener('click', () => {
    userPaused = !userPaused;
    renderPlayBtn();
    start();
  });

  root.addEventListener('pointerenter', () => { hoverPaused = true; stop(); });
  root.addEventListener('pointerleave', () => { hoverPaused = false; start(); });
  root.addEventListener('focusin', () => { hoverPaused = true; stop(); });
  root.addEventListener('focusout', (e) => {
    if (!root.contains(e.relatedTarget)) { hoverPaused = false; start(); }
  });
  track.addEventListener('touchstart', () => { stop(); }, { passive: true });
  track.addEventListener('touchend', () => { setTimeout(start, 4000); }, { passive: true });
  document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));

  // Controls ------------------------------------------------------------------------
  prevBtn?.addEventListener('click', () => { goTo(index - 1); restart(); });
  nextBtn?.addEventListener('click', () => { goTo(index + 1); restart(); });

  track.addEventListener('keydown', (e) => {
    const forward = isRTL() ? 'ArrowLeft' : 'ArrowRight';
    const back = isRTL() ? 'ArrowRight' : 'ArrowLeft';
    const map = { [forward]: index + 1, [back]: index - 1, Home: 0, End: positions() - 1 };
    if (!(e.key in map)) return;
    e.preventDefault();
    goTo(map[e.key]);
  });

  // Keep the active dot in sync with swipes / native scrolling.
  let raf;
  track.addEventListener('scroll', () => {
    cancelAnimationFrame(raf);
    raf = requestAnimationFrame(() => {
      const i = Math.round(Math.abs(track.scrollLeft) / step());
      if (i !== index) { index = Math.min(i, positions() - 1); render(); }
    });
  }, { passive: true });

  // Rebuild when the number of visible slides or the language/direction changes.
  let lastPerView = perView();
  new ResizeObserver(() => {
    if (perView() !== lastPerView) { lastPerView = perView(); buildDots(); goTo(index, false); }
  }).observe(track);

  buildDots();
  // Only autoplay while the carousel is on screen.
  new IntersectionObserver(([e]) => {
    hoverPaused = hoverPaused && e.isIntersecting;
    e.isIntersecting ? start() : stop();
  }).observe(root);
}

export function initCarousels() {
  document.querySelectorAll('[data-carousel]').forEach(initCarousel);
}
