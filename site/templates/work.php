<?php
/**
 * Work: all projects. Filter by service or impact area with ?service= or ?area=.
 * Columns (2 or 3) is a page setting: two by default, three once there is more work.
 */
$services = ['labs', 'strategy', 'brand', 'digital'];
$service  = in_array(get('service'), $services, true) ? get('service') : null;
$area     = is_string(get('area')) ? wove_areas()->find(get('area')) : null;
$projects = wove_projects();
if ($service) $projects = $projects->filter(fn ($p) => in_array($service, wove_services($p), true));
if ($area) $projects = $projects->filter(fn ($p) => wove_area($p)?->is($area));
$projects = $projects->paginate(12);
$query    = fn (array $q) => $page->url() . (($q = array_filter($q)) ? '?' . http_build_query($q) : '');
snippet('header', ['current' => 'work']);
?>
<?php snippet('components/page-header', ['kicker' => $page->title()->value(), 'statement' => $page->statement()->or('Our work')->value(), 'lead' => $page->intro()->value()]) ?>

<section class="section wrapper" aria-labelledby="all-projects">
<div data-filter-results>
  <div class="section__head work__head">
    <h2 class="section-header__name" id="all-projects">All projects</h2>
    <div class="cluster">
      <?php snippet('components/filter', ['label' => 'All services', 'clearUrl' => $query(['area' => $area?->slug()]), 'options' => array_map(fn ($s) => ['label' => ucfirst($s), 'url' => $query(['service' => $s, 'area' => $area?->slug()]), 'selected' => $s === $service], $services)]) ?>
      <?php snippet('components/filter', ['label' => 'All impact areas', 'clearUrl' => $query(['service' => $service]), 'options' => wove_areas()->map(fn ($a) => ['label' => $a->title()->value(), 'url' => $query(['service' => $service, 'area' => $a->slug()]), 'selected' => $area?->is($a)])->values()]) ?>
    </div>
  </div>
<?php if ($projects->isEmpty()): ?>
  <p>No projects match yet. <a href="<?= $page->url() ?>">See all work</a></p>
<?php else: ?>
  <div class="grid grid--<?= $page->columns()->value() === '3' ? 3 : 2 ?>">
<?php foreach ($projects as $project): ?>
    <div data-filter-item><?php snippet('components/project-card', wove_project_card($project)) ?></div>
<?php endforeach ?>
  </div>
<?php endif ?>
<?php if ($projects->pagination()->hasNextPage()): ?>
  <p class="work__more"><?php snippet('components/button', ['label' => 'Show more', 'url' => $projects->pagination()->nextPageUrl(), 'variant' => 'outline']) ?></p>
<?php endif ?>
</div>
</section>

<?php snippet('sections/contact', ['page' => $page]) ?>
<?php snippet('footer', ['scripts' => ['filter']]) ?>
