<?php
/** Impact area: its light tone at the top. Projects from its clients, the teams on them, and posts. */
$inArea   = fn ($p) => wove_area($p)?->is($page);
$projects = wove_projects()->filter($inArea);
$posts    = wove_posts()->filter($inArea);
$news     = wove_announcements()->filter(fn ($a) => $a->area()->toPage()?->is($page))->first();
snippet('header', ['bodyClass' => trim(wove_area_class($page) . ' has-colour-top')]);
?>
<?php snippet('components/page-header', [
  'kicker'    => $page->title()->value(),
  'statement' => $page->statement()->or($page->title())->value(),
  'lead'      => $page->intro()->value(),
  'coloured'  => true,
  'news'      => $news ? ['label' => 'Latest', 'date' => $news->date()->toDate('M Y'), 'title' => $news->title()->value(), 'body' => $news->text()->excerpt(90), 'url' => $news->link()->or(page('wove-mind')?->url())->value(), 'linkLabel' => 'Read it'] : null,
]) ?>

<?php snippet('sections/projects', ['projects' => $projects, 'columns' => 2, 'limit' => 4, 'heading' => 'Projects']) ?>

<?php
$used = [];
foreach ($projects as $project) $used = array_merge($used, wove_services($project));
$teams = wove_service_pages()->filter(fn ($s) => in_array($s->slug(), $used, true));
if ($teams->isNotEmpty()): ?>
<section class="section wrapper" aria-labelledby="teams">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => 'Teams working on this', 'id' => 'teams']) ?></div>
  <div class="grid grid--3">
<?php foreach ($teams->limit(3) as $team): ?>
    <?php snippet('components/service-card', ['url' => $team->url(), 'title' => $team->title()->value(), 'body' => $team->summary()->value(), 'linkLabel' => 'About ' . $team->title()->value()]) ?>
<?php endforeach ?>
  </div>
</section>
<?php endif ?>

<?php $quotes = wove_testimonials($page->testimonials()->toPages()); if ($quotes): ?>
<div class="section"><?php snippet('components/testimonial', ['items' => $quotes, 'background' => 'section']) ?></div>
<?php endif ?>

<?php
snippet('sections/posts', ['posts' => $posts, 'limit' => 3, 'heading' => $page->title()->value() . ' in Wove Mind', 'link' => ['label' => 'All writing', 'url' => page('wove-mind')?->url()], 'id' => 'area-posts']);
$prev = $page->prevListed() ?? wove_areas()->last();
$next = $page->nextListed() ?? wove_areas()->first();
snippet('sections/where-next', ['items' => [
  $prev && !$prev->is($page) ? ['title' => $prev->title()->value(), 'body' => 'The previous area', 'url' => $prev->url()] : [],
  $next && !$next->is($page) ? ['title' => $next->title()->value(), 'body' => 'The next area', 'url' => $next->url()] : [],
  ['title' => 'Impact areas', 'body' => 'All seven areas', 'url' => page('impact-areas')?->url()],
]]);
snippet('sections/contact', ['page' => $page]);
snippet('footer');
