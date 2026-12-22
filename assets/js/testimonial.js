// Testimonial rotation: every 6 seconds, with a Pause button. Off with reduced motion.
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  document.querySelectorAll('[data-testimonial]').forEach((root) => {
    const items = [...root.querySelectorAll('.testimonial__item')];
    const clients = [...root.querySelectorAll('.testimonial__clients li')];
    const pause = root.querySelector('[data-testimonial-pause]');
    let i = 0;
    let timer = null;
    const show = (n) => {
      items[i].hidden = true;
      clients[i]?.classList.remove('is-current');
      clients[i]?.removeAttribute('aria-current');
      i = n % items.length;
      items[i].hidden = false;
      clients[i]?.classList.add('is-current');
      clients[i]?.setAttribute('aria-current', 'true');
    };
    const start = () => { timer = setInterval(() => show(i + 1), 6000); pause.textContent = 'Pause'; };
    const stop = () => { clearInterval(timer); timer = null; pause.textContent = 'Play'; };
    pause.hidden = false;
    pause.addEventListener('click', () => (timer ? stop() : start()));
    root.addEventListener('focusin', () => timer && clearInterval(timer));
    root.addEventListener('focusout', () => timer && start());
    start();
  });
})();
