<?php
/**
 * Post header, centred: for project pages and Wove Mind posts.
 * Options: pill (text in an area-coloured pill), tag (service slug), meta, title (the h1), lead.
 */
?>
<header class="post-header wrapper">
<?php if (!empty($pill) || !empty($tag) || !empty($meta)): ?>
  <p class="post-header__meta">
<?php if (!empty($pill)): ?>
    <span class="post-header__pill"><?= html($pill) ?></span>
<?php endif ?>
<?php if (!empty($tag)): ?>
    <?php snippet('components/tag', ['service' => $tag]) ?>
<?php endif ?>
<?php if (!empty($meta)): ?>
    <span><?= html($meta) ?></span>
<?php endif ?>
  </p>
<?php endif ?>
  <h1 class="post-header__title"><?= html($title ?? '') ?></h1>
<?php if (!empty($lead)): ?>
  <p class="post-header__lead"><?= html($lead) ?></p>
<?php endif ?>
</header>
