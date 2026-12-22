// Filters update the list in place: the page doesn't reload or jump to the top.
// Without this file each option is still a plain link to the filtered page.
(() => {
  document.querySelectorAll('[data-filter-results]').forEach((region) => {
    const status = document.createElement('p');
    status.className = 'visually-hidden';
    status.setAttribute('role', 'status');
    region.after(status);

    const load = async (url, push) => {
      region.setAttribute('aria-busy', 'true');
      try {
        const response = await fetch(url, { headers: { 'X-Requested-With': 'fetch' } });
        if (!response.ok) throw new Error(response.status);
        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        const next = page.querySelector('[data-filter-results]');
        if (!next) throw new Error('no results');
        region.replaceChildren(...next.childNodes);
        region.classList.remove('is-updated');
        void region.offsetWidth;
        region.classList.add('is-updated');
        if (push) history.pushState({ filter: true }, '', url);
        const count = region.querySelectorAll('[data-filter-item], .post-card, .post-row').length;
        status.textContent = count === 1 ? '1 result' : `${count} results`;
        region.querySelector('.filter__button')?.focus({ preventScroll: true });
        // If fewer results leave the filters above the screen, bring them back into view.
        if (region.getBoundingClientRect().top < 0) {
          const smooth = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
          region.scrollIntoView({ behavior: smooth, block: 'start' });
        }
      } catch {
        location.href = url;
      } finally {
        region.removeAttribute('aria-busy');
      }
    };

    region.addEventListener('click', (event) => {
      const link = event.target.closest('.filter a, a.filter__button');
      if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) return;
      const url = new URL(link.href, location.href);
      if (url.origin !== location.origin) return;
      event.preventDefault();
      load(url.href, true);
    });

    window.addEventListener('popstate', () => load(location.href, false));
  });
})();
