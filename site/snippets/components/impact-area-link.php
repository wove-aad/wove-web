<?php /** Impact area link (pill). Options: label, url, selected (bool), dot (area class, such as area-futures: shows the area's colour dot in place of the arrow). */ ?>
<a class="pill<?= ($selected ?? false) ? ' is-selected' : '' ?><?= !empty($dot) ? ' ' . html($dot) : '' ?>" href="<?= html($url ?? '#') ?>"<?= ($selected ?? false) ? ' aria-current="page"' : '' ?>>
<?php if (!empty($dot)): ?>
  <span class="pill__dot" aria-hidden="true"></span> <span class="pill__label"><?= html($label ?? '') ?></span>
<?php else: ?>
  <span class="pill__label"><?= html($label ?? '') ?></span> <span aria-hidden="true"><?= ($selected ?? false) ? '↓' : '→' ?></span>
<?php endif ?>
</a>
