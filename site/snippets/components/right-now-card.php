<?php
/** Right now card: a Home announcement. Options: service, title, url (optional; announcements need no link). */
$tag = !empty($url) ? 'a' : 'div';
?>
<<?= $tag ?> class="right-now-card"<?= !empty($url) ? ' href="' . html($url) . '"' : '' ?>>
<?php if (!empty($service)): ?>
  <span class="right-now-card__service"><span class="right-now-card__dot right-now-card__dot--<?= html($service) ?>" aria-hidden="true"></span><?= html(ucfirst($service)) ?></span>
<?php endif ?>
  <p class="right-now-card__title"><?= html($title ?? '') ?></p>
</<?= $tag ?>>
