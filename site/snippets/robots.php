<?php
/** /robots.txt. Staging is never indexed; the live site points to the sitemap. */
$isStaging = str_contains(kirby()->environment()->host(), 'staging');
?>
User-agent: *
<?php if ($isStaging): ?>
Disallow: /
<?php else: ?>
Disallow: /panel
Sitemap: <?= url('sitemap.xml') ?>

<?php endif ?>
