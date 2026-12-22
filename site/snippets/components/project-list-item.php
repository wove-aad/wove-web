<?php /** Project list item (Home, beside the featured project). Options: url, service, title, active (bool). */ ?>
<a class="project-list-item<?= ($active ?? true) ? '' : ' is-inactive' ?>" href="<?= html($url ?? '#') ?>">
<?php if (!empty($service)): ?>
  <?php snippet('components/tag', ['service' => $service]) ?>
<?php endif ?>
  <span class="project-list-item__title"><?= html($title ?? '') ?></span>
</a>
