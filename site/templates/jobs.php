<?php /** Jobs: open roles, newest first. */
$jobs = $page->children()->listed()->sortBy('date', 'desc');
snippet('header', ['current' => 'people']); ?>
<?php snippet('components/page-header', ['kicker' => $page->title()->value(), 'statement' => $page->statement()->or('Work with us.')->value(), 'lead' => $page->intro()->value()]) ?>
<section class="section wrapper" aria-labelledby="roles">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => 'Open roles', 'id' => 'roles']) ?></div>
<?php if ($jobs->isEmpty()): ?>
  <p>No open roles right now. <?= $page->noRoles()->kti() ?></p>
<?php else: ?>
  <div class="grid grid--3">
<?php foreach ($jobs as $job): ?>
    <?php snippet('components/news-card', ['label' => 'We’re hiring', 'date' => $job->date()->toDate('F Y'), 'title' => $job->title()->value(), 'body' => $job->summary()->value(), 'url' => $job->url(), 'linkLabel' => 'Read the role', 'level' => 3]) ?>
<?php endforeach ?>
  </div>
<?php endif ?>
</section>
<?php snippet('sections/contact', ['page' => $page]) ?>
<?php snippet('footer') ?>
