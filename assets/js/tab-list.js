// Tab list: ARIA tabs from 1024px, an accordion below. Without this file every item shows.
(() => {
  const wide = matchMedia('(min-width: 1024px)');
  document.querySelectorAll('[data-tab-list]').forEach((root) => {
    const tablist = root.querySelector('[role="tablist"]');
    const tabs = [...root.querySelectorAll('[role="tab"]')];
    const panels = [...root.querySelectorAll('.tab-list__item')];
    const toggles = [...root.querySelectorAll('.tab-list__toggle')];
    let current = 0;

    const select = (n, focus = false) => {
      current = n;
      tabs.forEach((t, k) => { t.setAttribute('aria-selected', k === n); t.tabIndex = k === n ? 0 : -1; });
      panels.forEach((p, k) => { p.hidden = k !== n; });
      if (focus) tabs[n].focus();
    };

    const setMode = () => {
      if (wide.matches) {
        root.dataset.mode = 'tabs';
        tablist.hidden = false;
        panels.forEach((p, k) => {
          p.setAttribute('role', 'tabpanel');
          p.setAttribute('aria-labelledby', tabs[k].id);
          p.tabIndex = 0;
          p.querySelector('.tab-list__content').hidden = false;
        });
        select(current);
      } else {
        root.dataset.mode = 'accordion';
        tablist.hidden = true;
        panels.forEach((p, k) => {
          p.hidden = false;
          p.removeAttribute('role');
          p.removeAttribute('aria-labelledby');
          p.removeAttribute('tabindex');
          const open = toggles[k].getAttribute('aria-expanded') === 'true';
          p.querySelector('.tab-list__content').hidden = !open;
        });
      }
    };

    tabs.forEach((tab, k) => {
      tab.addEventListener('click', () => select(k));
      tab.addEventListener('keydown', (e) => {
        const keys = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
        if (e.key in keys) { e.preventDefault(); select((k + keys[e.key] + tabs.length) % tabs.length, true); }
        if (e.key === 'Home') { e.preventDefault(); select(0, true); }
        if (e.key === 'End') { e.preventDefault(); select(tabs.length - 1, true); }
      });
    });

    toggles.forEach((btn) => {
      btn.disabled = false;
      btn.addEventListener('click', () => {
        const open = btn.getAttribute('aria-expanded') !== 'true';
        btn.setAttribute('aria-expanded', open);
        document.getElementById(btn.getAttribute('aria-controls')).hidden = !open;
      });
    });

    wide.addEventListener('change', setMode);
    setMode();
  });
})();
