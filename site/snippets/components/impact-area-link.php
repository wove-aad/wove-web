<?php /** Impact area link (pill). Options: label, url, selected (bool). */ ?>
<a class="pill<?= ($selected ?? false) ? ' is-selected' : '' ?>" href="<?= html($url ?? '#') ?>"<?= ($selected ?? false) ? ' aria-current="page"' : '' ?>>
  <span class="pill__label"><?= html($label ?? '') ?></span> <span aria-hidden="true"><?= ($selected ?? false) ? '↓' : '→' ?></span>
</a>
