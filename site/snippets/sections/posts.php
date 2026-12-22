<?php
/**
 * Wove Mind posts in threes. Cards always come three to a row; one or two
 * left over show as list rows. Options: posts (Pages), heading, label, link, id, limit.
 */
$posts = isset($limit) ? $posts->limit($limit) : $posts;
if ($posts->isEmpty()) return;
$all   = $posts->values();
$cards = array_slice($all, 0, intdiv(count($all), 3) * 3);
$rows  = array_slice($all, count($cards));
$id    = $id ?? 'posts';
?>
<section class="section wrapper" aria-labelledby="<?= $id ?>">
<?php if (!empty($heading)): ?>
  <div class="section__head"><?php snippet('components/section-header', ['type' => isset($label) ? 'statement' : 'label', 'label' => $label ?? null, 'heading' => $heading, 'link' => $link ?? null, 'id' => $id]) ?></div>
<?php endif ?>
<?php if ($cards): ?>
  <div class="grid grid--3">
<?php foreach ($cards as $post): ?>
    <?php snippet('components/post-card', wove_post_card($post)) ?>
<?php endforeach ?>
  </div>
<?php endif ?>
<?php if ($rows): ?>
  <div class="posts__rows">
<?php foreach ($rows as $post): ?>
    <?php snippet('components/post-card', wove_post_card($post, 'E')) ?>
<?php endforeach ?>
  </div>
<?php endif ?>
</section>
