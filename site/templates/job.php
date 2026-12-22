<?php /** One role. */
snippet('header', ['current' => 'people']); ?>
<article>
  <?php snippet('components/post-header', ['meta' => 'We’re hiring · ' . $page->date()->toDate('F Y'), 'title' => $page->title()->value(), 'lead' => $page->summary()->value()]) ?>
  <div class="article section wrapper"><?= $page->text()->toBlocks() ?></div>
</article>
<?php snippet('sections/where-next', ['items' => [['title' => 'Jobs', 'body' => 'All open roles', 'url' => $page->parent()?->url()], ['title' => 'People', 'body' => 'Who you’d work with', 'url' => page('people')?->url()]]]) ?>
<?php snippet('footer') ?>
