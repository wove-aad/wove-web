<?php
/**
 * Home: the approved A6 design, built as designed.
 * Hero, Right now, services, testimonials, recent projects, impact areas, Wove Mind, contact.
 */
$rightNow = wove_announcements()->filterBy('home', true)->limit(8);
$rightNow = $rightNow->isNotEmpty() ? $rightNow : wove_announcements()->limit(8);
$projects = $page->projects()->toPages();
$projects = $projects->isNotEmpty() ? $projects : wove_projects()->limit(5);
$lead     = $projects->first();
$area     = $page->featuredArea()->toPage();
$areaWork = $page->featuredProject()->toPage();
$areaProjects = $area ? wove_projects()->filter(fn ($p) => wove_area($p)?->is($area) && !$p->is($areaWork))->limit(3) : null;
$posts    = $page->posts()->toPages();
$posts    = $posts->isNotEmpty() ? $posts : wove_posts()->limit(3);
snippet('header');
?>
<div class="home-intro">
<section class="home-hero wrapper">
  <div class="home-hero__text">
    <h1 class="home-hero__title"><?= $page->statement()->or('Shape a better Ireland')->html() ?></h1>
    <p class="home-hero__strap"><?= $page->strapline()->or('Strategy, design & technology studio.')->html() ?></p>
  </div>
<?php if ($art = $page->illustration()->toFile()): ?>
  <div class="home-hero__art"><?php snippet('picture', ['file' => $art, 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 30vw, 60vw']) ?></div>
<?php endif ?>
</section>

<?php if ($rightNow->isNotEmpty()): ?>
<section class="home-now" aria-labelledby="right-now" data-carousel>
  <div class="home-now__head wrapper">
    <h2 class="home-now__label" id="right-now">Right now</h2>
    <div class="home-now__arrows" hidden>
      <button class="home-now__arrow" type="button" data-carousel-prev aria-label="Previous">←</button>
      <button class="home-now__arrow" type="button" data-carousel-next aria-label="Next">→</button>
    </div>
  </div>
  <ul class="home-now__list" data-carousel-track>
<?php foreach ($rightNow as $item): ?>
    <li><?php snippet('components/right-now-card', ['service' => wove_services($item)[0] ?? null, 'title' => $item->title()->value(), 'url' => $item->link()->value() ?: null]) ?></li>
<?php endforeach ?>
  </ul>
</section>
<?php endif ?>
</div>

<?php $services = wove_service_pages(); if ($services->isNotEmpty()): ?>
<section class="section wrapper" aria-labelledby="home-services">
  <div class="section__head"><?php snippet('components/section-header', ['label' => 'Services', 'heading' => $page->servicesStatement()->or('We help clients create lasting change through four connected services.')->value(), 'link' => ['label' => 'All services', 'url' => page('services')?->url()], 'id' => 'home-services']) ?></div>
  <div class="home-services">
<?php foreach ($services as $service): ?>
    <?php snippet('components/service-photo-card', ['url' => $service->url(), 'name' => $service->title()->value(), 'body' => $service->summary()->value(), 'image' => wove_cover($service)]) ?>
<?php endforeach ?>
  </div>
</section>
<?php endif ?>

<?php $quotes = wove_testimonials($page->testimonials()->toPages()); if ($quotes): ?>
<section class="section wrapper" aria-label="What clients say"><?php snippet('components/testimonial', ['items' => $quotes]) ?></section>
<?php endif ?>

<?php if ($lead): ?>
<section class="section wrapper" aria-labelledby="home-projects">
  <div class="section__head"><?php snippet('components/section-header', ['label' => 'Recent projects', 'heading' => $page->projectsStatement()->or('For over 20 years, we have used human-centred design to help public institutions, cultural organisations and mission-led companies turn ambition into action.')->value(), 'link' => ['label' => 'All projects', 'url' => page('work')?->url()], 'id' => 'home-projects']) ?></div>
  <div class="home-projects" data-project-preview>
    <div class="home-projects__leads">
<?php foreach ($projects->limit(5) as $project): $n = $projects->indexOf($project); ?>
      <a class="home-projects__lead" href="<?= $project->url() ?>"<?= $n ? ' hidden' : '' ?>>
        <span class="home-projects__image"><?php snippet('components/media', ['image' => wove_cover($project), 'ratio' => 3 / 2, 'sizes' => '(min-width: 1024px) 60vw, 100vw']) ?></span>
<?php if ($s = wove_services($project)[0] ?? null): ?>
        <?php snippet('components/tag', ['service' => $s]) ?>
<?php endif ?>
        <span class="home-projects__title"><?= $project->title()->html() ?></span>
<?php if ($project->intro()->isNotEmpty()): ?>
        <span class="home-projects__excerpt"><?= $project->intro()->excerpt(160) ?></span>
<?php endif ?>
        <span class="home-projects__link">Read the project <span aria-hidden="true">→</span></span>
      </a>
<?php endforeach ?>
    </div>
    <div class="home-projects__list">
<?php foreach ($projects->limit(5) as $project): $n = $projects->indexOf($project); ?>
      <?php snippet('components/project-list-item', ['url' => $project->url(), 'service' => wove_services($project)[0] ?? null, 'title' => $project->title()->value(), 'active' => $n === 0]) ?>
<?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php $areas = wove_areas(); if ($areas->isNotEmpty()): ?>
<section class="section wrapper" aria-labelledby="home-areas">
  <div class="home-areas__head">
    <?php snippet('components/section-header', ['label' => 'Impact areas', 'heading' => $page->areasStatement()->or('We deliver change for clients right across Irish society.')->value(), 'id' => 'home-areas']) ?>
    <div class="cluster home-areas__links">
<?php foreach ($areas as $a): ?>
      <?php snippet('components/impact-area-link', ['label' => $a->title()->value(), 'url' => $a->url(), 'dot' => wove_area_class($a)]) ?>
<?php endforeach ?>
      <?php snippet('components/text-link', ['label' => 'All impact areas', 'url' => page('impact-areas')?->url()]) ?>
    </div>
  </div>
</section>
<?php endif ?>
<?php if ($area && $areaWork): $areaClient = $areaWork->client()->toPage(); ?>
<section class="home-areas <?= wove_area_class($area) ?>" aria-labelledby="home-spotlight">
  <div class="wrapper">
    <div class="home-areas__feature">
      <div class="home-areas__text">
        <p class="home-areas__kicker"><span class="post-header__pill">Project spotlight</span> <?= $areaClient?->title()->html() ?></p>
        <h2 class="home-areas__question" id="home-spotlight"><?= $page->areaQuestion()->or($areaWork->title())->html() ?></h2>
        <p class="home-areas__body"><?= $areaWork->intro()->excerpt(160) ?></p>
        <?php snippet('components/text-link', $areaClient
          ? ['label' => 'Read about our work with ' . $areaClient->title()->value(), 'url' => $areaClient->url()]
          : ['label' => 'See the full project', 'url' => $areaWork->url()]) ?>
      </div>
      <div class="home-areas__image"><?php snippet('components/media', ['image' => wove_cover($areaWork), 'ratio' => 4 / 5, 'sizes' => '(min-width: 1024px) 30vw, 100vw']) ?></div>
    </div>
<?php if ($areaProjects && $areaProjects->isNotEmpty()): ?>
    <ul class="home-areas__posts" aria-label="More projects in <?= $area->title()->html() ?>">
<?php foreach ($areaProjects as $project): ?>
      <li><a href="<?= $project->url() ?>"><span class="home-areas__post-title"><?= $project->title()->html() ?></span><span class="home-areas__post-meta"><?= html(implode(' · ', array_filter([$project->client()->toPage()?->title()->value(), implode(', ', array_map('ucfirst', wove_services($project)))]))) ?></span></a></li>
<?php endforeach ?>
    </ul>
<?php endif ?>
  </div>
</section>
<?php endif ?>

<div class="home-mind">
  <?php snippet('sections/posts', ['posts' => $posts, 'label' => 'Wove Mind', 'heading' => $page->postsStatement()->or('Our space for thinking, sharing and understanding.')->value(), 'link' => ['label' => 'All writing', 'url' => page('wove-mind')?->url()], 'id' => 'home-mind']) ?>
</div>

<section class="home-contact wrapper" aria-labelledby="home-contact">
  <h2 class="home-contact__title" id="home-contact"><?= $page->contactPrompt()->or('Have a project in mind?')->html() ?></h2>
  <?php snippet('components/button', ['label' => 'Get in touch', 'url' => page('contact')?->url() ?? url('contact')]) ?>
</section>
<?php snippet('footer', ['scripts' => ['testimonial', 'carousel', 'project-preview']]) ?>
