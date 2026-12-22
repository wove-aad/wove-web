// Carousel arrows for a scrolling list. They show only when the cards overflow,
// and update when the window changes size. Without this file the list still scrolls sideways.
(() => {
  document.querySelectorAll('[data-carousel]').forEach((root) => {
    const track = root.querySelector('[data-carousel-track]');
    const prev = root.querySelector('[data-carousel-prev]');
    const next = root.querySelector('[data-carousel-next]');
    if (!track || !prev || !next) return;
    const arrows = prev.parentElement;
    const update = () => { arrows.hidden = track.scrollWidth - track.clientWidth < 8; };
    const step = () => (track.querySelector('li')?.offsetWidth ?? track.clientWidth) + 16;
    const behavior = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior }));
    next.addEventListener('click', () => track.scrollBy({ left: step(), behavior }));
    new ResizeObserver(update).observe(track);
    update();
  });
})();
