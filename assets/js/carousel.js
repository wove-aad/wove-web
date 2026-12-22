// Carousel arrows for a scrolling list. Without this file the list still scrolls sideways.
(() => {
  document.querySelectorAll('[data-carousel]').forEach((root) => {
    const track = root.querySelector('[data-carousel-track]');
    const arrows = root.querySelector('[data-carousel-prev]')?.parentElement;
    if (!track || !arrows || track.scrollWidth <= track.clientWidth) return;
    arrows.hidden = false;
    const step = () => (track.querySelector('li')?.offsetWidth ?? track.clientWidth) + 16;
    const smooth = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    root.querySelector('[data-carousel-prev]').addEventListener('click', () => track.scrollBy({ left: -step(), behavior: smooth }));
    root.querySelector('[data-carousel-next]').addEventListener('click', () => track.scrollBy({ left: step(), behavior: smooth }));
  });
})();
