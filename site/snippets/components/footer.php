<?php
/**
 * Footer (from A6): three impact statements, wordmark with Accessibility and
 * Capability statement, the newsletter sign-up, and one legal row.
 * Options: facts (list of ['title', 'text']).
 */
$facts = $facts ?? [
  ['title' => 'Powered by wind turbines', 'text' => 'Our hosted technology runs on green energy.'],
  ['title' => 'Ireland’s first B Corp', 'text' => 'The first design agency in Ireland to receive B Corp certification.'],
  ['title' => 'Since 2005', 'text' => 'Working with public and civic Ireland.'],
];
?>
<footer class="footer">
  <div class="wrapper">
    <ul class="footer__facts">
<?php foreach ($facts as $fact): ?>
      <li class="footer__fact"><p class="footer__fact-title"><?= html($fact['title']) ?></p><p><?= html($fact['text']) ?></p></li>
<?php endforeach ?>
    </ul>
    <div class="footer__middle">
      <div class="footer__identity">
        <a class="footer__logo" href="<?= url() ?>"><?php snippet('brand/logo') ?></a>
        <p class="footer__links"><a href="<?= url('accessibility') ?>">Accessibility</a> · <a href="<?= url('capability-statement') ?>">Capability statement</a></p>
      </div>
      <?php snippet('components/email-field', ['id' => 'footer-newsletter', 'action' => url('newsletter')]) ?>
    </div>
    <div class="footer__legal">
      <p>© <?= date('Y') ?> Wove Group</p>
      <p><a href="<?= url('privacy') ?>">Privacy</a> · <a href="https://www.linkedin.com/company/wove-group">LinkedIn</a> · <a href="https://www.instagram.com/wove.group">Instagram</a></p>
    </div>
  </div>
</footer>
