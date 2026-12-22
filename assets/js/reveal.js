// Sections fade in gently as they come into view, one moment at a time.
// Only sections below the fold at load are hidden first, so nothing on screen flickers.
// Off with reduced motion, and everything stays visible without JavaScript.
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
  const items = [...document.querySelectorAll('main .section, main .home-now, main .home-areas, main .home-mind, main .home-contact')]
    .filter((el) => !el.parentElement.closest('.section, .home-areas, .home-mind'))
    .filter((el) => el.getBoundingClientRect().top > window.innerHeight);
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-revealed');
      observer.unobserve(entry.target);
    });
  }, { rootMargin: '0px 0px -10% 0px' });
  items.forEach((el) => { el.classList.add('reveal'); observer.observe(el); });
})();
