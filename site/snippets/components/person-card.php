<?php /** Person card. Options: url, name, role, image, level. */ $level = $level ?? 3; ?>
<a class="person-card" href="<?= html($url ?? '#') ?>">
  <span class="person-card__image"><?php snippet('components/media', ['image' => $image ?? null, 'ratio' => 3 / 4, 'sizes' => '(min-width: 1024px) 25vw, 50vw']) ?></span>
  <h<?= $level ?> class="person-card__name"><?= html($name ?? '') ?></h<?= $level ?>>
<?php if (!empty($role)): ?>
  <span class="person-card__role"><?= html($role) ?></span>
<?php endif ?>
</a>
