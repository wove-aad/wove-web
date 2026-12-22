<?php
/** Project cards. Options: projects (Pages), columns (2 | 3), heading, label, link, id, limit. */
$projects = isset($limit) ? $projects->limit($limit) : $projects;
if ($projects->isEmpty()) return;
$columns = ($columns ?? 3) === 2 ? 2 : 3;
$id = $id ?? 'projects';
?>
<section class="section wrapper" aria-labelledby="<?= $id ?>">
<?php if (!empty($heading)): ?>
  <div class="section__head"><?php snippet('components/section-header', ['type' => isset($label) ? 'statement' : 'label', 'label' => $label ?? null, 'heading' => $heading, 'link' => $link ?? null, 'id' => $id]) ?></div>
<?php endif ?>
  <div class="grid grid--<?= $columns ?>">
<?php foreach ($projects as $project): ?>
    <?php snippet('components/project-card', wove_project_card($project)) ?>
<?php endforeach ?>
  </div>
</section>
