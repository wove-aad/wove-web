<?php
/** Service page: Labs, Strategy, Brand or Digital. The page slug is the service. */
$service  = $page->slug();
$has      = fn ($p) => in_array($service, wove_services($p), true);
$projects = wove_projects()->filter($has);
$posts    = wove_posts()->filter($has);
$news     = wove_announcements()->filter($has);
$latest   = $news->first();
$feature  = $page->feature()->toPage();
snippet('header', ['current' => 'services']);
?>
<?php snippet('components/page-header', [
  'kicker'    => $page->title()->value(),
  'statement' => $page->statement()->or($page->title())->value(),
  'lead'      => $page->intro()->value(),
  'news'      => $latest ? ['label' => 'Currently', 'date' => $latest->date()->toDate('M Y'), 'title' => $latest->title()->value(), 'body' => $latest->text()->excerpt(90), 'url' => $latest->link()->or('#news')->value(), 'linkLabel' => 'Read more'] : null,
]) ?>

<?php snippet('sections/projects', ['projects' => $projects, 'columns' => 2, 'limit' => 4, 'label' => 'Projects', 'heading' => $page->projectsHeading()->or('Recent ' . $page->title() . ' work')->value(), 'link' => ['label' => 'All ' . $page->title() . ' work', 'url' => page('work')?->url() . '?service=' . $service]]) ?>

<?php $help = $page->help()->toStructure(); if ($help->isNotEmpty()): ?>
<section class="section wrapper" aria-labelledby="help">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => 'How we can help', 'id' => 'help']) ?></div>
  <?php snippet('components/tab-list', ['id' => 'help-tabs', 'items' => $help->map(fn ($i) => [
    'label' => $i->label()->value(), 'title' => $i->title()->or($i->label())->value(), 'body' => $i->text()->value(), 'image' => $i->image()->toFile(),
  ])->values()]) ?>
</section>
<?php endif ?>

<?php if ($page->why()->isNotEmpty()): ?>
<section class="section wrapper"><?php snippet('components/split-text', ['label' => 'Why we work this way', 'text' => $page->why()->kt()]) ?></section>
<?php endif ?>

<?php if ($feature): ?>
<section class="section wrapper" aria-label="Featured">
  <?php snippet('components/feature', ['url' => $feature->url(), 'title' => $feature->title()->value(), 'body' => $feature->intro()->excerpt(160), 'image' => wove_cover($feature), 'colour' => $feature->seriesColour()->or('lime')->value()]) ?>
</section>
<?php endif ?>

<?php snippet('sections/posts', ['posts' => $posts, 'limit' => 3, 'heading' => $page->title() . ' in Wove Mind', 'link' => ['label' => 'All writing', 'url' => page('wove-mind')?->url()], 'id' => 'service-posts']) ?>
<?php snippet('sections/news', ['items' => $news->limit(3), 'heading' => 'News from ' . $page->title()]) ?>

<?php $quotes = wove_testimonials($page->testimonials()->toPages()); if ($quotes): ?>
<section class="section wrapper" aria-labelledby="who">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => 'Who we work with', 'id' => 'who']) ?></div>
  <?php snippet('components/testimonial', ['items' => $quotes]) ?>
</section>
<?php endif ?>

<?php snippet('sections/contact', ['page' => $page]) ?>

<?php $others = wove_service_pages()->not($page); if ($others->isNotEmpty()): ?>
<section class="section wrapper" aria-labelledby="other-services">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => 'Other services', 'id' => 'other-services']) ?></div>
  <div class="grid grid--3">
<?php foreach ($others->limit(3) as $other): ?>
    <?php snippet('components/service-card', ['url' => $other->url(), 'title' => $other->title()->value(), 'body' => $other->summary()->value()]) ?>
<?php endforeach ?>
  </div>
</section>
<?php endif ?>
<?php snippet('footer', ['scripts' => ['testimonial', 'tab-list']]) ?>
