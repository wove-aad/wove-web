<?php
/**
 * Tab list (How we work, What we did): up to eight items. Without JavaScript
 * every item shows as a stacked list. With it: tabs from 1024px, an accordion below.
 * Options: id, items (list of ['label', 'title', 'body', 'image']).
 */
$id    = $id ?? 'tabs';
$items = array_values(array_slice($items ?? [], 0, 8));
?>
<div class="tab-list" data-tab-list>
  <div class="tab-list__tabs" role="tablist" hidden>
<?php foreach ($items as $i => $item): ?>
    <button class="tab-list__tab" type="button" role="tab" id="<?= $id ?>-tab-<?= $i ?>" aria-controls="<?= $id ?>-panel-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i ? ' tabindex="-1"' : '' ?>><?= html($item['label']) ?></button>
<?php endforeach ?>
  </div>
<?php foreach ($items as $i => $item): ?>
  <section class="tab-list__item" id="<?= $id ?>-panel-<?= $i ?>">
    <h3 class="tab-list__heading"><button class="tab-list__toggle" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="<?= $id ?>-content-<?= $i ?>" disabled><?= html($item['label']) ?></button></h3>
    <div class="tab-list__content" id="<?= $id ?>-content-<?= $i ?>">
      <span class="tab-list__image"><?php snippet('components/media', ['image' => $item['image'] ?? null, 'ratio' => 1, 'sizes' => '(min-width: 1024px) 30vw, 100vw']) ?></span>
      <div class="tab-list__text">
        <p class="tab-list__title"><?= html($item['title'] ?? $item['label']) ?></p>
        <p class="tab-list__body"><?= html($item['body'] ?? '') ?></p>
      </div>
    </div>
  </section>
<?php endforeach ?>
</div>
