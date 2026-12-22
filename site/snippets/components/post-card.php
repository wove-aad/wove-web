<?php
/**
 * Wove Mind post card. The style comes from the data, not the editor:
 *   no series + cover  -> A, photo card
 *   series + cover     -> F, series card with picture
 *   series, no cover   -> G, series text card
 *   style 'E'          -> list row (when a section has only two posts)
 * Options: url, title, service, author, authorMeta, avatar, image,
 * series (name), seriesColour ('lime' | 'lilac' | 'coral'), style (force 'E'), level.
 */
$level  = $level ?? 3;
$image  = $image ?? null;
$series = $series ?? null;
$style  = $style ?? ($series ? ($image ? 'F' : 'G') : 'A');
$colour = $seriesColour ?? 'lime';
$h = fn ($t) => '<h' . $level . ' class="post-card__title">' . html($t) . '</h' . $level . '>';
?>
<?php if ($style === 'E'): ?>
<a class="post-row" href="<?= html($url ?? '#') ?>">
  <span class="post-row__image"><?php snippet('components/media', ['image' => $image, 'ratio' => 3 / 2, 'sizes' => '12.5rem']) ?></span>
  <span class="post-row__text">
<?php if (!empty($service)): ?>
    <span class="post-row__service"><?= html(ucfirst($service)) ?></span>
<?php endif ?>
    <?= str_replace('post-card__title', 'post-row__title', $h($title ?? '')) ?>
  </span>
<?php if (!empty($author)): ?>
  <span class="post-row__author"><?php snippet('components/author', ['name' => $author, 'avatar' => $avatar ?? null]) ?></span>
<?php endif ?>
<?php if (!empty($authorMeta)): ?>
  <span class="post-row__time"><?= html($authorMeta) ?></span>
<?php endif ?>
</a>
<?php elseif ($style === 'A'): ?>
<a class="post-card post-card--photo" href="<?= html($url ?? '#') ?>">
  <span class="post-card__bg"><?php snippet('components/media', ['image' => $image, 'sizes' => '(min-width: 1024px) 33vw, 100vw']) ?></span>
<?php if (!empty($service)): ?>
  <?php snippet('components/tag', ['service' => $service]) ?>
<?php else: ?>
  <span></span>
<?php endif ?>
  <span class="post-card__caption">
    <?= $h($title ?? '') ?>
<?php if (!empty($author)): ?>
    <?php snippet('components/author', ['name' => $author, 'meta' => $authorMeta ?? null, 'avatar' => $avatar ?? null]) ?>
<?php endif ?>
  </span>
</a>
<?php else: ?>
<a class="post-card post-card--series post-card--<?= $colour ?><?= $style === 'G' ? ' post-card--text' : '' ?>" href="<?= html($url ?? '#') ?>">
  <span class="post-card__top">
    <?= $h($title ?? '') ?>
<?php if ($style === 'F'): ?>
    <span class="post-card__inset"><?php snippet('components/media', ['image' => $image, 'sizes' => '(min-width: 1024px) 30vw, 90vw']) ?></span>
<?php endif ?>
  </span>
  <span class="post-card__series"><?= html($series) ?></span>
</a>
<?php endif ?>
