<?php /** Contact block. Options: prompt, name ("Name, Role"), avatar (File|null), button (['label', 'url']). */ ?>
<div class="contact-block">
  <div class="contact-block__person">
<?php if (($avatar ?? null) instanceof Kirby\Cms\File): ?>
    <img class="contact-block__avatar" src="<?= $avatar->crop(160, 160)->url() ?>" alt="" width="80" height="80" loading="lazy">
<?php else: ?>
    <span class="contact-block__avatar" aria-hidden="true"></span>
<?php endif ?>
    <div class="contact-block__text">
      <p class="contact-block__prompt"><?= html($prompt ?? 'Have a project in mind?') ?></p>
<?php if (!empty($name)): ?>
      <p class="contact-block__name"><?= html($name) ?></p>
<?php endif ?>
    </div>
  </div>
  <?php snippet('components/button', array_merge(['label' => 'Talk to us', 'url' => '/contact', 'arrow' => true], $button ?? [])) ?>
</div>
