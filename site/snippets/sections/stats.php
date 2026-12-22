<?php
/** Stats row from a structure field (figure, label). Options: stats (Structure), heading, columns (3 | 4), tight (bool: smaller gap above). */
if ($stats->isEmpty()) return;
$columns = ($columns ?? 3) === 4 ? 4 : 3;
?>
<section class="section<?= !empty($tight) ? ' section--tight' : '' ?> wrapper"<?= empty($heading) ? ' aria-label="Results"' : '' ?>>
<?php if (!empty($heading)): ?>
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => $heading]) ?></div>
<?php endif ?>
  <div class="grid grid--<?= $columns ?>">
<?php foreach ($stats->limit($columns) as $stat): ?>
    <?php snippet('components/stat', ['figure' => $stat->figure()->value(), 'label' => $stat->label()->value()]) ?>
<?php endforeach ?>
  </div>
</section>
