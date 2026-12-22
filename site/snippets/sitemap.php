<?php
/** /sitemap.xml: every listed page except those in the sitemap.ignore option. */
echo '<?xml version="1.0" encoding="utf-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url>
    <loc><?= html(site()->url()) ?></loc>
    <lastmod><?= site()->homePage()->modified('c', 'date') ?></lastmod>
  </url>
<?php foreach ($pages as $p): ?>
  <url>
    <loc><?= html($p->url()) ?></loc>
    <lastmod><?= $p->modified('c', 'date') ?></lastmod>
  </url>
<?php endforeach ?>
</urlset>
