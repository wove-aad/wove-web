<?php
/**
 * Navigation: wordmark, main sections in the middle, studio links on the right.
 * On phones the links move into a menu (the popover attribute: no JavaScript needed).
 * Options: current (the id of the current page or section, e.g. 'work').
 */
$current = $current ?? null;
$main = ['work' => ['Work', '/work'], 'services' => ['Services', '/services'], 'wove-mind' => ['Wove Mind', '/wove-mind']];
$studio = ['approach' => ['Our approach', '/approach'], 'people' => ['Our team', '/people'], 'contact' => ['Contact us', '/contact']];
$link = function ($id, $item) use ($current) {
  return '<a href="' . url($item[1]) . '"' . ($current === $id ? ' aria-current="page"' : '') . '>' . html($item[0]) . '</a>';
};
?>
<nav class="navigation" aria-label="Main">
  <a class="navigation__logo" href="<?= url() ?>"><?php snippet('brand/logo') ?></a>
  <ul class="navigation__links navigation__links--main">
<?php foreach ($main as $id => $item): ?>
    <li><?= $link($id, $item) ?></li>
<?php endforeach ?>
  </ul>
  <ul class="navigation__links navigation__links--studio">
<?php foreach ($studio as $id => $item): ?>
    <li><?= $link($id, $item) ?></li>
<?php endforeach ?>
  </ul>
  <button class="navigation__menu-button" type="button" popovertarget="site-menu" aria-label="Open the menu">Menu</button>
  <div class="navigation__menu" id="site-menu" popover>
    <div class="navigation__menu-bar">
      <a class="navigation__logo" href="<?= url() ?>"><?php snippet('brand/logo') ?></a>
      <button class="navigation__menu-button" type="button" popovertarget="site-menu" popovertargetaction="hide">Close</button>
    </div>
    <ul class="navigation__menu-main">
<?php foreach ($main as $id => $item): ?>
      <li><?= $link($id, $item) ?></li>
<?php endforeach ?>
    </ul>
    <ul class="navigation__menu-studio">
<?php foreach ($studio as $id => $item): ?>
      <li><?= $link($id, $item) ?></li>
<?php endforeach ?>
    </ul>
  </div>
</nav>
