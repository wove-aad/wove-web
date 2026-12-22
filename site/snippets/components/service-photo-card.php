<?php /** Service photo card (Home). Expands on hover and focus. Options: url, name, body, image, service. */ ?>
<a class="service-photo-card" href="<?= html($url ?? '#') ?>">
  <span class="service-photo-card__bg"><?php snippet('components/media', ['image' => $image ?? null, 'sizes' => '(min-width: 1024px) 25vw, 50vw']) ?></span>
  <span class="service-photo-card__caption">
    <span class="service-photo-card__name">
      <?php if (!empty($service)): ?><span class="right-now-card__dot right-now-card__dot--<?= html($service) ?>" aria-hidden="true"></span><?php endif ?>
      <span class="service-photo-card__label"><?= html($name ?? '') ?></span>
      <span aria-hidden="true">→</span>
    </span>
<?php if (!empty($body)): ?>
    <span class="service-photo-card__body"><span><?= html($body) ?></span></span>
<?php endif ?>
  </span>
</a>
