<?php
/** A short list of announcements: date, title, arrow. Options: items (Pages), heading, link, id. */
if ($items->isEmpty()) return;
$id = $id ?? 'news';
?>
<section class="section wrapper" aria-labelledby="<?= $id ?>">
  <div class="section__head"><?php snippet('components/section-header', ['type' => 'label', 'heading' => $heading ?? 'News', 'link' => $link ?? null, 'id' => $id]) ?></div>
  <ul class="news-list">
<?php foreach ($items as $item): ?>
    <li>
<?php $href = $item->link()->value(); $tag = $href ? 'a' : 'div'; ?>
      <<?= $tag ?> class="news-list__item"<?= $href ? ' href="' . html($href) . '"' : '' ?>>
        <time datetime="<?= $item->date()->toDate('Y-m-d') ?>"><?= $item->date()->toDate('F Y') ?></time>
        <span class="news-list__title"><?= $item->title()->html() ?></span>
<?php if ($href): ?>
        <span aria-hidden="true">→</span>
<?php endif ?>
      </<?= $tag ?>>
    </li>
<?php endforeach ?>
  </ul>
</section>
