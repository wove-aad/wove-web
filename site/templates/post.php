<?php
/** Wove Mind post. Centred header, one image, the article in a reading column. */
$client = $page->client()->toPage();
$area   = wove_area($page);
$cover  = $page->cover()->toFile();
$tag    = wove_services($page)[0] ?? null;
snippet('header', ['current' => 'wove-mind']);
?>
<article>
  <?php snippet('components/post-header', [
    'tag'   => $tag,
    'meta'  => implode(' · ', array_filter([$client?->title()->value(), wove_reading_time($page)])),
    'title' => $page->title()->value(),
    'lead'  => $page->intro()->value(),
  ]) ?>

<?php if ($cover): ?>
  <div class="wrapper">
    <div class="feature-image"><?php snippet('components/media', ['image' => $cover, 'ratio' => 2, 'sizes' => '(min-width: 1440px) 1328px, 100vw', 'loading' => 'eager', 'fetchpriority' => 'high']) ?></div>
  </div>
<?php endif ?>

  <div class="article section wrapper">
    <?= $page->text()->toBlocks() ?>
<?php if ($author = $page->author()->toPage()): ?>
    <p class="article__author"><?php snippet('components/author', ['name' => $author->title()->value(), 'meta' => $author->role()->value(), 'avatar' => wove_cover($author)]) ?></p>
<?php endif ?>
  </div>
</article>

<?php
$service = $tag ? page('services/' . $tag) : null;
snippet('sections/where-next', ['items' => [
  $client ? ['title' => $client->title()->value(), 'body' => 'The client this post is from', 'url' => $client->url()] : [],
  $service ? ['title' => $service->title()->value(), 'body' => 'The team behind this', 'url' => $service->url()] : [],
  $area ? ['title' => $area->title()->value(), 'body' => 'More work in this area', 'url' => $area->url()] : ['title' => 'Wove Mind', 'body' => 'All writing', 'url' => page('wove-mind')?->url()],
]]);
snippet('sections/contact', ['page' => $page]);
snippet('footer');
