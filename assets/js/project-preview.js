// Home recent projects: hovering or focusing a project in the list shows it as the featured project.
// Without this file the first project is featured and the list items are plain links.
(() => {
  const wide = matchMedia('(min-width: 1024px)');
  document.querySelectorAll('[data-project-preview]').forEach((root) => {
    const leads = [...root.querySelectorAll('.home-projects__lead')];
    const items = [...root.querySelectorAll('.project-list-item')];
    if (leads.length < 2 || leads.length !== items.length) return;

    leads.forEach((lead, k) => {
      lead.hidden = false;
      lead.querySelectorAll('img').forEach((img) => { img.loading = 'eager'; });
      lead.classList.toggle('is-hidden', k !== 0);
      lead.inert = k !== 0;
    });

    const show = (n, force = false) => {
      if (!wide.matches && !force) return;
      leads.forEach((lead, k) => { lead.classList.toggle('is-hidden', k !== n); lead.inert = k !== n; });
      items.forEach((item, k) => item.classList.toggle('is-inactive', k !== n));
    };

    items.forEach((item, k) => {
      item.addEventListener('pointerenter', () => show(k));
      item.addEventListener('focus', () => show(k));
    });
    wide.addEventListener('change', () => { if (!wide.matches) show(0, true); });
  });
})();
