<?php
/** Feature: one Wove Mind post given a wide, coloured card. Options: url, title, body, image, colour ('lime' | 'lilac' | 'coral'), linkLabel. */
$colour = $colour ?? 'lime';
?>
<a class="feature feature--<?= html($colour) ?>" href="<?= html($url ?? '#') ?>">
  <span class="feature__text">
    <span class="feature__title"><?= html($title ?? '') ?></span>
<?php if (!empty($body)): ?>
    <span class="feature__body"><?= html($body) ?></span>
<?php endif ?>
    <span class="feature__link"><?= html($linkLabel ?? 'Read it') ?> <span aria-hidden="true">→</span></span>
  </span>
  <span class="feature__image"><?php snippet('components/media', ['image' => $image ?? null, 'ratio' => 4 / 3, 'sizes' => '(min-width: 1024px) 40vw, 100vw']) ?></span>
</a>
