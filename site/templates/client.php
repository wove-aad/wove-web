<?php
/** Client: takes its main impact area's colour. Light tone at the top, dark tone for the full-width testimonial. */
$area     = wove_area($page);
$projects = wove_projects()->filter(fn ($p) => $p->client()->toPage()?->is($page));
$posts    = wove_posts()->filter(fn ($p) => $p->client()->toPage()?->is($page));
$latest   = $posts->first();
snippet('header', ['current' => 'work', 'bodyClass' => trim(wove_area_class($area) . ' has-colour-top')]);
?>
<?php snippet('components/page-header', [
  'kicker'    => $page->title()->value(),
  'statement' => $page->statement()->or($page->title())->value(),
  'coloured'  => true,
  'news'      => $latest ? ['label' => 'Latest', 'date' => $latest->date()->toDate('Y'), 'title' => $latest->title()->value(), 'body' => $latest->intro()->excerpt(90), 'url' => $latest->url(), 'linkLabel' => 'Read the post'] : null,
]) ?>

<?php if ($page->intro()->isNotEmpty()): ?>
<section class="section section--tight wrapper"><?php snippet('components/split-text', ['label' => 'In short', 'text' => $page->intro()->kt()]) ?></section>
<?php endif ?>

<?php snippet('sections/stats', ['stats' => $page->stats()->toStructure(), 'tight' => true]) ?>
<?php snippet('sections/projects', ['projects' => $projects, 'columns' => 2, 'heading' => 'Projects']) ?>

<?php $quotes = wove_testimonials($page->testimonials()->toPages()); if ($quotes): ?>
<div class="section"><?php snippet('components/testimonial', ['items' => $quotes, 'background' => 'section']) ?></div>
<?php endif ?>

<?php
snippet('sections/posts', ['posts' => $posts, 'limit' => 3, 'heading' => $page->title()->value() . ' in Wove Mind', 'link' => ['label' => 'All writing', 'url' => page('wove-mind')?->url()], 'id' => 'client-posts']);
$next = $page->nextListed() ?? wove_clients()->first();
snippet('sections/where-next', ['items' => [
  $area ? ['title' => $area->title()->value(), 'body' => 'More work in this area', 'url' => $area->url()] : [],
  ['title' => 'Work', 'body' => 'All our clients', 'url' => page('work')?->url()],
  ($next && !$next->is($page)) ? ['title' => $next->title()->value(), 'body' => 'The next client', 'url' => $next->url()] : [],
]]);
snippet('sections/contact', ['page' => $page]);
snippet('footer');
