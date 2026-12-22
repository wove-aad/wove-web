<?php
/**
 * Project card. Options: url, title, client, meta, service, image (File|null),
 * size ('default' = card A, three across | 'large' = card F, two columns),
 * level (heading level, default 3).
 */
$size  = $size ?? 'default';
$level = $level ?? 3;
?>
<a class="project-card<?= $size === 'large' ? ' project-card--large' : '' ?>" href="<?= html($url ?? '#') ?>">
  <span class="project-card__image">
    <?php snippet('components/media', ['image' => $image ?? null, 'ratio' => 4 / 3, 'sizes' => $size === 'large' ? '(min-width: 768px) 50vw, 100vw' : '(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw']) ?>
<?php if (!empty($service) && $size !== 'large'): ?>
    <?php snippet('components/tag', ['service' => $service]) ?>
<?php endif ?>
  </span>
  <span class="project-card__text">
    <h<?= $level ?> class="project-card__title"><?= html($title ?? '') ?></h<?= $level ?>>
<?php if (!empty($client)): ?>
    <span class="project-card__client"><?= html($client) ?></span>
<?php endif ?>
<?php if (!empty($meta)): ?>
    <span class="project-card__meta"><?= html($meta) ?></span>
<?php endif ?>
  </span>
</a>
