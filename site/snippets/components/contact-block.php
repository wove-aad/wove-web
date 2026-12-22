<?php /** Contact block. Options: prompt, name, button (['label', 'url']). */ ?>
<div class="contact-block">
  <div class="contact-block__text">
    <p class="contact-block__prompt"><?= html($prompt ?? 'Have a project in mind?') ?></p>
<?php if (!empty($name)): ?>
    <p class="contact-block__name"><?= html($name) ?></p>
<?php endif ?>
  </div>
  <?php snippet('components/button', array_merge(['label' => 'Talk to us', 'url' => '/contact', 'arrow' => true], $button ?? [])) ?>
</div>
