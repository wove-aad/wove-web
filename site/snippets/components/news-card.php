<?php /** News card, beside a page header. Options: url, label, date, title, body, linkLabel, level. */ $level = $level ?? 2; ?>
<a class="news-card" href="<?= html($url ?? '#') ?>">
  <span class="news-card__top"><span class="news-card__label"><?= html($label ?? 'Latest') ?></span><span><?= html($date ?? '') ?></span></span>
  <h<?= $level ?> class="news-card__title"><?= html($title ?? '') ?></h<?= $level ?>>
<?php if (!empty($body)): ?>
  <span class="news-card__body"><?= html($body) ?></span>
<?php endif ?>
  <span class="card__link"><?= html($linkLabel ?? 'Read it') ?> <span aria-hidden="true">→</span></span>
</a>
