<?php /** Stats row from a structure field (figure, label). Options: stats (Structure). */
if ($stats->isEmpty()) return; ?>
<section class="section wrapper" aria-label="Results">
  <div class="grid grid--3">
<?php foreach ($stats->limit(3) as $stat): ?>
    <?php snippet('components/stat', ['figure' => $stat->figure()->value(), 'label' => $stat->label()->value()]) ?>
<?php endforeach ?>
  </div>
</section>
