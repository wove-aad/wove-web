<?php
/**
 * Filter. One choice. Works without JavaScript: each option is a link to a
 * filtered page. Options: label (shown when nothing is chosen),
 * options (list of ['label', 'url', 'selected']), clearUrl.
 */
$options  = $options ?? [];
$selected = array_values(array_filter($options, fn ($o) => !empty($o['selected'])))[0] ?? null;
?>
<?php if ($selected): ?>
<a class="filter__button is-selected" href="<?= html($clearUrl ?? '?') ?>"><?= html($selected['label']) ?> <span aria-hidden="true">✕</span><span class="visually-hidden">, clear filter</span></a>
<?php else: ?>
<details class="filter">
  <summary class="filter__button"><?= html($label ?? 'Filter') ?> <span aria-hidden="true">▾</span></summary>
  <ul class="filter__menu">
<?php foreach ($options as $o): ?>
    <li><a href="<?= html($o['url']) ?>"><?= html($o['label']) ?></a></li>
<?php endforeach ?>
  </ul>
</details>
<?php endif ?>
