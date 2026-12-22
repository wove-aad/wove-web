<?php
/**
 * Button. Options: label, url (renders a link) or type (renders a button),
 * variant ('primary' | 'outline'), arrow (bool), disabled (bool), attrs (array).
 */
$variant = $variant ?? 'primary';
$text = html($label ?? '') . (($arrow ?? false) ? ' <span aria-hidden="true">→</span>' : '');
$extra = '';
foreach (($attrs ?? []) as $k => $v) $extra .= ' ' . $k . '="' . html((string) $v) . '"';
?>
<?php if (!empty($url)): ?>
<a class="button button--<?= $variant ?>" href="<?= html($url) ?>"<?= $extra ?>><?= $text ?></a>
<?php else: ?>
<button class="button button--<?= $variant ?>" type="<?= $type ?? 'button' ?>"<?= ($disabled ?? false) ? ' disabled' : '' ?><?= $extra ?>><?= $text ?></button>
<?php endif ?>
