<?php /** Impact areas: the seven areas. */
snippet('header'); ?>
<?php snippet('components/page-header', ['kicker' => $page->title()->value(), 'statement' => $page->statement()->or($page->title())->value(), 'lead' => $page->intro()->value()]) ?>
<section class="section wrapper" aria-label="Impact areas">
  <div class="grid grid--3">
<?php foreach (wove_areas() as $area): ?>
    <div class="<?= wove_area_class($area) ?>"><?php snippet('components/where-next-card', ['url' => $area->url(), 'title' => $area->title()->value(), 'body' => $area->intro()->excerpt(100)]) ?></div>
<?php endforeach ?>
  </div>
</section>
<?php snippet('sections/contact', ['page' => $page]) ?>
<?php snippet('footer') ?>
