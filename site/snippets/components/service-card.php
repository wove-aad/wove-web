<?php /** Service card. Options: url, title, body, linkLabel ('Explore Strategy'), level. */ $level = $level ?? 3; ?>
<a class="card" href="<?= html($url ?? '#') ?>">
  <h<?= $level ?> class="card__title"><?= html($title ?? '') ?></h<?= $level ?>>
<?php if (!empty($body)): ?>
  <span class="card__body"><?= html($body) ?></span>
<?php endif ?>
  <span class="card__link"><?= html($linkLabel ?? 'Explore ' . ($title ?? '')) ?> <span aria-hidden="true">→</span></span>
</a>
