<?php /** Services: the four services as cards. */
snippet('header', ['current' => 'services']); ?>
<?php snippet('components/page-header', ['kicker' => $page->title()->value(), 'statement' => $page->statement()->or($page->title())->value(), 'lead' => $page->intro()->value()]) ?>
<section class="section wrapper" aria-label="Services">
  <div class="grid grid--2">
<?php foreach (wove_service_pages() as $service): ?>
    <?php snippet('components/service-card', ['url' => $service->url(), 'title' => $service->title()->value(), 'body' => $service->summary()->value()]) ?>
<?php endforeach ?>
  </div>
</section>
<?php snippet('sections/contact', ['page' => $page]) ?>
<?php snippet('footer') ?>
