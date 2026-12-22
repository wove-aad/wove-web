<?php
/**
 * Testimonial. Options: items (list of ['quote', 'name', 'client']),
 * background ('card' | 'section'). Section takes the impact area's dark tone
 * (set an area-* class on a parent).
 *
 * With more than one item: all quotes share one space, so the card is as tall as
 * the longest quote. The client names are buttons that slide to their quote. It
 * rotates every 6 seconds with a Pause button, except with reduced motion.
 * Without JavaScript every quote shows, one under the other.
 */
$items      = array_values($items ?? []);
$background = $background ?? 'card';
$rotates    = count($items) > 1;
if ($items === []) return;
$id = 'testimonial-' . substr(md5(json_encode($items)), 0, 6);
?>
<figure class="testimonial testimonial--<?= $background ?>"<?= $rotates ? ' data-testimonial' : '' ?>>
<?php if ($background === 'section'): ?><div class="wrapper"><?php endif ?>
  <div class="testimonial__card">
    <div class="testimonial__items">
<?php foreach ($items as $i => $item): ?>
      <div class="testimonial__item<?= $i === 0 ? ' is-current' : '' ?>" id="<?= $id ?>-<?= $i ?>">
        <blockquote class="testimonial__quote"><p>“<?= html($item['quote']) ?>”</p></blockquote>
        <figcaption class="testimonial__name"><?= html($item['name']) ?></figcaption>
      </div>
<?php endforeach ?>
    </div>
<?php if ($rotates): ?>
    <button class="testimonial__pause" type="button" hidden data-testimonial-pause>Pause</button>
<?php endif ?>
  </div>
<?php if ($rotates): ?>
  <ul class="testimonial__clients" aria-label="Show a quote from">
<?php foreach ($items as $i => $item): ?>
    <li><button type="button" class="testimonial__client" aria-controls="<?= $id ?>-<?= $i ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" disabled><?= html($item['client'] ?: $item['name']) ?></button></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
<?php if ($background === 'section'): ?></div><?php endif ?>
</figure>
