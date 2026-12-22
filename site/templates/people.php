<?php
/** People: everyone, the latest job as the news card, and the studio. */
$job = page('jobs')?->children()->listed()->sortBy('date', 'desc')->first();
snippet('header', ['current' => 'people']);
?>
<?php snippet('components/page-header', [
  'kicker'    => $page->title()->value(),
  'statement' => $page->statement()->or($page->title())->value(),
  'lead'      => $page->intro()->value(),
  'news'      => $job ? ['label' => 'We’re hiring', 'date' => $job->date()->toDate('F Y'), 'title' => $job->title()->value(), 'body' => $job->summary()->value(), 'url' => $job->url(), 'linkLabel' => 'Read the role'] : null,
]) ?>

<section class="section wrapper" aria-labelledby="everyone">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => 'Everyone', 'id' => 'everyone']) ?></div>
  <div class="grid grid--people">
<?php foreach (wove_people() as $person): ?>
    <?php snippet('components/person-card', ['url' => $person->url(), 'name' => $person->title()->value(), 'role' => $person->role()->value(), 'image' => wove_cover($person)]) ?>
<?php endforeach ?>
  </div>
</section>

<?php if ($page->studio()->isNotEmpty()): ?>
<section class="section wrapper stack">
<?php if ($image = $page->studioImage()->toFile()): ?>
  <div class="feature-image"><?php snippet('components/media', ['image' => $image, 'ratio' => 12 / 5, 'sizes' => '(min-width: 1440px) 1328px, 100vw']) ?></div>
<?php endif ?>
  <?php snippet('components/split-text', ['label' => 'The studio', 'text' => $page->studio()->kt()]) ?>
</section>
<?php endif ?>

<?php snippet('sections/contact', ['page' => $page]) ?>
<?php snippet('footer') ?>
