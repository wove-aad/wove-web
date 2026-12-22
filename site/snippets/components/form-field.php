<?php
/** Form field: a label and a text input or textarea. Options: id, name, label, type ('text' | 'email' | 'date' | 'textarea'), value, required, autocomplete, hint. */
$type = $type ?? 'text';
$id   = $id ?? $name;
?>
<div class="form-field">
  <label class="form-field__label" for="<?= html($id) ?>"><?= html($label ?? '') ?><?= ($required ?? false) ? '' : ' <span class="form-field__optional">(optional)</span>' ?></label>
<?php if (!empty($hint)): ?>
  <p class="form-field__hint" id="<?= html($id) ?>-hint"><?= html($hint) ?></p>
<?php endif ?>
<?php if ($type === 'textarea'): ?>
  <textarea class="form-field__input form-field__input--area" id="<?= html($id) ?>" name="<?= html($name) ?>" rows="5" maxlength="5000"<?= ($required ?? false) ? ' required' : '' ?><?= !empty($hint) ? ' aria-describedby="' . html($id) . '-hint"' : '' ?>><?= html($value ?? '') ?></textarea>
<?php else: ?>
  <input class="form-field__input" id="<?= html($id) ?>" name="<?= html($name) ?>" type="<?= html($type) ?>" value="<?= html($value ?? '') ?>" maxlength="500"<?= !empty($autocomplete) ? ' autocomplete="' . html($autocomplete) . '"' : '' ?><?= ($required ?? false) ? ' required' : '' ?><?= !empty($hint) ? ' aria-describedby="' . html($id) . '-hint"' : '' ?>>
<?php endif ?>
</div>
