<?php
/** Where next: up to three cards. Options: items (list of ['title', 'body', 'url']), heading. */
$items = array_slice(array_values(array_filter($items ?? [], fn ($i) => !empty($i['url']))), 0, 3);
if ($items === []) return;
?>
<section class="section wrapper" aria-labelledby="where-next">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => $heading ?? 'Where next', 'id' => 'where-next']) ?></div>
  <div class="grid grid--3">
<?php foreach ($items as $item): ?>
    <?php snippet('components/where-next-card', $item) ?>
<?php endforeach ?>
  </div>
</section>
