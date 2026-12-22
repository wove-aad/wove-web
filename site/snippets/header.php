<?php
/**
 * Opens the page: <head>, skip link, site header, and <main>.
 * footer.php closes it. SEO fields come from the seo tab (tabs/seo.yml).
 */
$seoTitle = (string) $page->seoTitle()->value();
$seoTitle = ($seoTitle === '' || $seoTitle === $page->slug()) ? $page->title()->value() : $seoTitle;
$fullTitle = $page->isHomePage() ? $site->title()->value() : $seoTitle . ' | ' . $site->title()->value();
$description = (string) $page->seoDescription()->value();
$robots = $page->robots()->split(',');
$robotsContent = (in_array('noindex', $robots) ? 'noindex' : 'index') . ', ' . (in_array('nofollow', $robots) ? 'nofollow' : 'follow');
?>
<!DOCTYPE html>
<html lang="<?= $kirby->language()?->code() ?? 'en' ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html($fullTitle) ?></title>
<?php if ($description !== ''): ?>
  <meta name="description" content="<?= html($description) ?>">
<?php endif ?>
  <meta name="robots" content="<?= $robotsContent ?>">
  <link rel="canonical" href="<?= $page->url() ?>">
  <meta property="og:title" content="<?= html($seoTitle) ?>">
  <meta property="og:url" content="<?= $page->url() ?>">
  <meta property="og:type" content="website">
  <link rel="preload" href="/assets/fonts/Ballinger-Regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/InstrumentSerif-Regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= wove_asset('/assets/css/main.css') ?>">
</head>
<body<?= !empty($bodyClass) ? ' class="' . html($bodyClass) . '"' : '' ?>>
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <?php snippet('components/navigation', ['current' => $current ?? null]) ?>
  </header>
  <main id="main" tabindex="-1">
