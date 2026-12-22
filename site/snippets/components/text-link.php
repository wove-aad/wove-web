<?php /** Text link with an arrow. Options: label, url. */ ?>
<a class="text-link" href="<?= html($url ?? '#') ?>"><?= html($label ?? '') ?> <span aria-hidden="true">→</span></a>
