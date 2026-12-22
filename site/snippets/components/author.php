<?php /** Author. Options: name, meta (e.g. "3 min read"), avatar (File|null). */ ?>
<span class="author">
<?php if (($avatar ?? null) instanceof Kirby\Cms\File): ?>
  <img class="author__avatar" src="<?= $avatar->crop(72, 72)->url() ?>" alt="" width="36" height="36" loading="lazy">
<?php else: ?>
  <span class="author__avatar" aria-hidden="true"></span>
<?php endif ?>
  <span class="author__text">
    <span class="author__name"><?= html($name ?? '') ?></span>
<?php if (!empty($meta)): ?>
    <span class="author__meta"><?= html($meta) ?></span>
<?php endif ?>
  </span>
</span>
