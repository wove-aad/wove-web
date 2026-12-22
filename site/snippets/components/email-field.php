<?php
/**
 * Email field with a button (the newsletter sign-up). Options: id, label,
 * placeholder, action (form url), button, value, error (message), success (message).
 */
$id = $id ?? 'newsletter-email';
$error = $error ?? null;
?>
<?php if (!empty($success)): ?>
<div class="email-field">
  <p class="email-field__label"><?= html($label ?? 'Newsletter') ?></p>
  <p class="email-field__message" role="status"><?= html($success) ?></p>
</div>
<?php else: ?>
<form class="email-field" method="post" action="<?= html($action ?? '') ?>" novalidate>
  <label class="email-field__label" for="<?= $id ?>"><?= html($label ?? 'Newsletter') ?></label>
  <span class="email-field__row">
    <input class="email-field__input" id="<?= $id ?>" name="email" type="email" autocomplete="email" required
      placeholder="<?= html($placeholder ?? 'Your email') ?>" value="<?= html($value ?? '') ?>"<?= $error ? ' aria-invalid="true" aria-describedby="' . $id . '-error"' : '' ?>>
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <span class="visually-hidden"><label for="<?= $id ?>-website">Leave this empty</label><input id="<?= $id ?>-website" name="website" type="text" tabindex="-1" autocomplete="off"></span>
    <?php snippet('components/button', ['label' => $button ?? 'Sign up', 'type' => 'submit']) ?>
  </span>
<?php if ($error): ?>
  <p class="email-field__message email-field__message--error" id="<?= $id ?>-error"><?= html($error) ?></p>
<?php endif ?>
</form>
<?php endif ?>
