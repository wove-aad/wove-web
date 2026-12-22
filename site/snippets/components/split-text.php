<?php /** Split text: a name on the left, paragraphs on the right. Options: label, text (HTML, already escaped/kirbytext), level. */ $level = $level ?? 2; ?>
<div class="split-text">
  <h<?= $level ?> class="split-text__label"><?= html($label ?? '') ?></h<?= $level ?>>
  <div class="split-text__body flow"><?= $text ?? '' ?></div>
</div>
