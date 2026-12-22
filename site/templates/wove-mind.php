<?php
/** Wove Mind: all posts in threes. Filter by service with ?service=. */
$services = ['labs', 'strategy', 'brand', 'digital'];
$service  = in_array(get('service'), $services, true) ? get('service') : null;
$posts    = wove_posts();
if ($service) $posts = $posts->filter(fn ($p) => in_array($service, wove_services($p), true));
$posts    = $posts->paginate(12);
snippet('header', ['current' => 'wove-mind']);
?>
<?php snippet('components/page-header', ['kicker' => $page->title()->value(), 'statement' => $page->statement()->or('Our space for thinking, sharing and understanding.')->value(), 'lead' => $page->intro()->value()]) ?>

<div data-filter-results>
<div class="section wrapper cluster">
  <?php snippet('components/filter', ['label' => 'All services', 'clearUrl' => $page->url(), 'options' => array_map(fn ($s) => ['label' => ucfirst($s), 'url' => $page->url() . '?service=' . $s, 'selected' => $s === $service], $services)]) ?>
</div>
<?php if ($posts->isEmpty()): ?>
<p class="section wrapper">No posts yet.</p>
<?php endif ?>
<?php snippet('sections/posts', ['posts' => $posts]) ?>
<?php if ($posts->pagination()->hasNextPage()): ?>
<p class="section wrapper work__more"><?php snippet('components/button', ['label' => 'Show more', 'url' => $posts->pagination()->nextPageUrl(), 'variant' => 'outline']) ?></p>
<?php endif ?>
</div>
<?php snippet('sections/contact', ['page' => $page]) ?>
<?php snippet('footer', ['scripts' => ['filter']]) ?>
