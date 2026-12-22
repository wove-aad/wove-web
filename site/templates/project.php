<?php
/**
 * Project: a post about one project. Stays neutral: the impact area shows
 * only as the pill in the header and the light tone on the testimonial card.
 */
$area   = wove_area($page);
$client = $page->client()->toPage();
$cover  = wove_cover($page);
snippet('header', ['current' => 'work', 'bodyClass' => wove_area_class($area)]);
?>
<?php snippet('components/post-header', [
  'pill'  => implode(' · ', array_filter([$area?->title()->value(), $client?->title()->value()])),
  'title' => $page->title()->value(),
  'lead'  => $page->intro()->value(),
]) ?>

<?php if ($cover): ?>
<div class="section wrapper">
  <div class="feature-image"><?php snippet('components/media', ['image' => $cover, 'ratio' => 16 / 9, 'sizes' => '(min-width: 1440px) 1328px, 100vw', 'loading' => 'eager', 'fetchpriority' => 'high']) ?></div>
</div>
<?php endif ?>

<?php if ($page->inShort()->isNotEmpty()): ?>
<section class="section section--tight wrapper"><?php snippet('components/split-text', ['label' => 'In short', 'text' => $page->inShort()->kt()]) ?></section>
<?php endif ?>

<?php snippet('sections/stats', ['stats' => $page->stats()->toStructure(), 'tight' => true]) ?>

<?php foreach (['wayHere' => 'The way here', 'wayThrough' => 'The way through'] as $field => $label): ?>
<?php if ($page->$field()->isNotEmpty()): ?>
<section class="section wrapper"><?php snippet('components/split-text', ['label' => $label, 'text' => $page->$field()->kt()]) ?></section>
<?php endif ?>
<?php endforeach ?>

<?php $did = $page->whatWeDid()->toStructure(); if ($did->isNotEmpty()): ?>
<section class="section wrapper" aria-labelledby="what-we-did">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => 'What we did', 'id' => 'what-we-did']) ?></div>
  <?php snippet('components/tab-list', ['id' => 'what-we-did-tabs', 'items' => $did->map(fn ($i) => [
    'label' => $i->label()->value(), 'title' => $i->title()->or($i->label())->value(), 'body' => $i->text()->value(), 'image' => $i->image()->toFile(),
  ])->values()]) ?>
</section>
<?php endif ?>

<?php if ($page->wayForward()->isNotEmpty()): ?>
<section class="section wrapper"><?php snippet('components/split-text', ['label' => 'The way forward', 'text' => $page->wayForward()->kt()]) ?></section>
<?php endif ?>

<?php $quotes = wove_testimonials($page->testimonials()->toPages()); if ($quotes): ?>
<section class="section wrapper"><?php snippet('components/testimonial', ['items' => $quotes]) ?></section>
<?php endif ?>

<?php snippet('sections/stats', ['stats' => $page->highlights()->toStructure(), 'heading' => 'Highlights', 'columns' => 4]) ?>

<section class="section wrapper" aria-label="Credits">
  <dl class="credits">
<?php if ($services = wove_services($page)): ?>
    <div><dt><?= count($services) > 1 ? 'Teams' : 'Team' ?></dt><dd class="cluster"><?php foreach ($services as $s) snippet('components/tag', ['service' => $s]) ?></dd></div>
<?php endif ?>
<?php if ($client): ?>
    <div><dt>Client</dt><dd><a href="<?= $client->url() ?>"><?= $client->title()->html() ?></a></dd></div>
<?php endif ?>
<?php if ($page->when()->isNotEmpty()): ?>
    <div><dt>When</dt><dd><?= $page->when()->html() ?></dd></div>
<?php endif ?>
<?php if ($page->with()->isNotEmpty()): ?>
    <div><dt>With</dt><dd><?= $page->with()->html() ?></dd></div>
<?php endif ?>
  </dl>
</section>

<?php
$service = page('services/' . (wove_services($page)[0] ?? ''));
snippet('sections/where-next', ['items' => [
  $service ? ['title' => $service->title()->value(), 'body' => 'The team that led this', 'url' => $service->url()] : [],
  $area ? ['title' => $area->title()->value(), 'body' => 'More work in this area', 'url' => $area->url()] : [],
  ['title' => 'Work', 'body' => 'All our clients', 'url' => page('work')?->url()],
]]);
snippet('sections/contact', ['page' => $page]);
snippet('footer', ['scripts' => ['tab-list']]);
