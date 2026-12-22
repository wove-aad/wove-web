<?php
/** Contact: details, a project enquiry form and a tender invite form (handled in controllers/contact.php). */
snippet('header', ['current' => 'contact']);
$form = function (string $type, string $anchor, string $heading, array $fields, string $button) use ($sent, $error, $errorType, $data, $page) { ?>
<section class="contact-form" id="<?= $anchor ?>" aria-labelledby="<?= $anchor ?>-heading">
  <h2 class="contact-form__heading" id="<?= $anchor ?>-heading"><?= html($heading) ?></h2>
<?php if ($sent === $type): ?>
  <p class="contact-form__message" role="status">Thanks. We’ve got your message and will reply within two working days.</p>
<?php else: ?>
<?php if ($errorType === $type): ?>
  <p class="contact-form__message contact-form__message--error" role="alert"><?= html($error) ?></p>
<?php endif ?>
  <form class="stack" method="post" action="<?= $page->url() ?>#<?= $anchor ?>" novalidate>
    <input type="hidden" name="form_type" value="<?= $type ?>">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <span class="visually-hidden"><label for="<?= $type ?>-website">Leave this empty</label><input id="<?= $type ?>-website" name="website" type="text" tabindex="-1" autocomplete="off"></span>
<?php foreach ($fields as $field): ?>
    <?php snippet('components/form-field', array_merge($field, ['id' => $type . '-' . $field['name'], 'value' => $errorType === $type ? ($data[$field['name']] ?? '') : ''])) ?>
<?php endforeach ?>
    <?php snippet('components/button', ['label' => $button, 'type' => 'submit']) ?>
  </form>
<?php endif ?>
</section>
<?php };
?>
<?php snippet('components/page-header', ['kicker' => $page->title()->value(), 'statement' => $page->statement()->or('Let’s talk.')->value(), 'lead' => $page->intro()->value()]) ?>

<div class="section wrapper contact">
  <div class="contact__details flow">
    <?= $page->details()->kt() ?>
  </div>
  <div class="contact__forms">
<?php
$form('enquiry', 'enquiries', 'Start a project', [
  ['name' => 'name', 'label' => 'Name', 'required' => true, 'autocomplete' => 'name'],
  ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email'],
  ['name' => 'organisation', 'label' => 'Organisation', 'autocomplete' => 'organization'],
  ['name' => 'scope', 'label' => 'What you’d like to do', 'type' => 'textarea'],
  ['name' => 'timeline', 'label' => 'Timeline', 'hint' => 'For example, start in March, launch by autumn'],
], 'Send');
$form('tender', 'tenders', 'Invite us to tender', [
  ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email'],
  ['name' => 'rft_reference', 'label' => 'RFT reference'],
  ['name' => 'portal', 'label' => 'Portal', 'hint' => 'For example, eTenders'],
  ['name' => 'closing_date', 'label' => 'Closing date', 'type' => 'date'],
  ['name' => 'framework', 'label' => 'Framework'],
  ['name' => 'note', 'label' => 'Note', 'type' => 'textarea'],
], 'Send the invite');
?>
  </div>
</div>
<?php snippet('footer') ?>
