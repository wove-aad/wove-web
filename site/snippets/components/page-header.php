<?php
/**
 * Page header: kicker, serif statement (the page h1) and an optional news card.
 * Options: kicker, statement, news (news card options), coloured (bool: area light tone behind),
 * pill (bool: kicker as an area pill, for project pages), lead.
 */
$coloured = $coloured ?? false;
$pill     = $pill ?? false;
?>
<header class="page-header<?= $coloured ? ' page-header--coloured' : '' ?>">
  <div class="page-header__inner wrapper">
    <div class="page-header__text">
<?php if (!empty($kicker)): ?>
      <p class="page-header__kicker<?= $pill ? ' page-header__kicker--pill' : '' ?>"><?= html($kicker) ?></p>
<?php endif ?>
      <h1 class="page-header__statement"><?= html($statement ?? '') ?></h1>
<?php if (!empty($lead)): ?>
      <p class="page-header__lead"><?= html($lead) ?></p>
<?php endif ?>
    </div>
<?php if (!empty($news)): ?>
    <div class="page-header__news"><?php snippet('components/news-card', $news) ?></div>
<?php endif ?>
  </div>
</header>
