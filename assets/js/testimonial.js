// Testimonial: the client names slide to their quote. With motion allowed it also
// rotates every 6 seconds, with a Pause button, and stops while focus is inside.
(() => {
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const interval = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--motion-testimonial-interval')) * 1000 || 6000;
  document.querySelectorAll('[data-testimonial]').forEach((root) => {
    const items = [...root.querySelectorAll('.testimonial__item')];
    const clients = [...root.querySelectorAll('.testimonial__client')];
    const pause = root.querySelector('[data-testimonial-pause]');
    let current = 0;
    let timer = null;
    let paused = still;

    const show = (n) => {
      current = (n + items.length) % items.length;
      items.forEach((item, k) => {
        item.classList.toggle('is-current', k === current);
        item.setAttribute('aria-hidden', k === current ? 'false' : 'true');
      });
      clients.forEach((c, k) => c.setAttribute('aria-pressed', k === current ? 'true' : 'false'));
    };
    const start = () => { clearInterval(timer); if (!paused) timer = setInterval(() => show(current + 1), interval); };
    const stop = () => { clearInterval(timer); timer = null; };

    root.classList.add('is-ready');
    show(0);
    clients.forEach((c, k) => { c.disabled = false; c.addEventListener('click', () => { show(k); start(); }); });

    if (!still) {
      pause.hidden = false;
      pause.addEventListener('click', () => {
        paused = !paused;
        pause.textContent = paused ? 'Play' : 'Pause';
        paused ? stop() : start();
      });
      root.addEventListener('focusin', stop);
      root.addEventListener('focusout', (e) => { if (!root.contains(e.relatedTarget)) start(); });
      start();
    }
  });
})();
