<?php
/**
 * Any page without its own template. Temporary during the rebuild:
 * shows the title and text so content can be checked.
 */
snippet('header') ?>
<article class="page-default flow">
  <h1><?= $page->title()->html() ?></h1>
<?php if ($page->blocks()->isNotEmpty()): ?>
  <?= $page->blocks()->toBlocks() ?>
<?php elseif ($page->text()->isNotEmpty()): ?>
  <?= $page->text()->kt() ?>
<?php endif ?>
</article>
<?php snippet('footer') ?>
