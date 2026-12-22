<?php
/**
 * Testimonial. Options: items (list of ['quote', 'name', 'client']),
 * background ('card' | 'section'). Section takes the impact area's dark tone
 * (set an area-* class on a parent). With more than one item it rotates every
 * 6 seconds, with a Pause button, and never with reduced motion.
 */
$items      = array_values($items ?? []);
$background = $background ?? 'card';
$rotates    = count($items) > 1;
if ($items === []) return;
?>
<figure class="testimonial testimonial--<?= $background ?>"<?= $rotates ? ' data-testimonial' : '' ?>>
<?php if ($background === 'section'): ?><div class="wrapper"><?php endif ?>
  <div class="testimonial__card">
<?php foreach ($items as $i => $item): ?>
    <div class="testimonial__item"<?= $i > 0 ? ' hidden' : '' ?>>
      <blockquote class="testimonial__quote"><p>“<?= html($item['quote']) ?>”</p></blockquote>
      <figcaption class="testimonial__name"><?= html($item['name']) ?></figcaption>
    </div>
<?php endforeach ?>
<?php if ($rotates): ?>
    <button class="testimonial__pause" type="button" hidden data-testimonial-pause>Pause</button>
<?php endif ?>
  </div>
<?php if ($rotates): ?>
  <ul class="testimonial__clients" aria-label="Clients">
<?php foreach ($items as $i => $item): ?>
    <li<?= $i === 0 ? ' class="is-current" aria-current="true"' : '' ?>><?= html($item['client'] ?? '') ?></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
<?php if ($background === 'section'): ?></div><?php endif ?>
</figure>
