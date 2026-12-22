<?php
/**
 * Section header. type 'statement': a label and a serif one-liner.
 * type 'label': a Ballinger Medium name only. Options: type, label, heading,
 * link (['label', 'url']), level (default 2), id.
 */
$type  = $type ?? 'statement';
$level = $level ?? 2;
$id    = $id ?? null;
?>
<div class="section-header section-header--<?= $type ?>">
  <div class="section-header__text">
<?php if ($type === 'statement'): ?>
<?php if (!empty($label)): ?>
    <p class="section-header__label"><?= html($label) ?></p>
<?php endif ?>
    <h<?= $level ?> class="section-header__heading"<?= $id ? ' id="' . html($id) . '"' : '' ?>><?= html($heading ?? '') ?></h<?= $level ?>>
<?php else: ?>
    <h<?= $level ?> class="section-header__name"<?= $id ? ' id="' . html($id) . '"' : '' ?>><?= html($heading ?? $label ?? '') ?></h<?= $level ?>>
<?php endif ?>
  </div>
<?php if (!empty($link['url'])): ?>
  <?php snippet('components/text-link', $link) ?>
<?php endif ?>
</div>
