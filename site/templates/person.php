<?php
/** Person: photo, role, a short bio and what they have written. */
$posts = wove_posts()->filter(fn ($p) => $p->author()->toPage()?->is($page));
snippet('header', ['current' => 'people']);
?>
<div class="person wrapper">
  <div class="person__image"><?php snippet('components/media', ['image' => wove_cover($page), 'ratio' => 3 / 4, 'sizes' => '(min-width: 1024px) 33vw, 100vw', 'loading' => 'eager']) ?></div>
  <div class="person__text flow">
    <h1 class="person__name"><?= $page->title()->html() ?></h1>
<?php if ($page->role()->isNotEmpty()): ?>
    <p class="person__role"><?= $page->role()->html() ?></p>
<?php endif ?>
    <?= $page->bio()->kt() ?>
  </div>
</div>
<?php snippet('sections/posts', ['posts' => $posts, 'limit' => 3, 'heading' => 'Writing by ' . $page->title(), 'id' => 'person-posts']) ?>
<?php snippet('sections/where-next', ['items' => [['title' => 'People', 'body' => 'Everyone at Wove', 'url' => page('people')?->url()]]]) ?>
<?php snippet('footer') ?>
