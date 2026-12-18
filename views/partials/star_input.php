<?php
/**
 * Pure-CSS star rating made of radio buttons.
 * Vars: $name, $idp (id prefix), $value (0-5), $label, optional $allowZero, $required
 */
$value = (int) ($value ?? 0);
?>
<div class="star-input" role="radiogroup" aria-label="<?= e($label ?? 'Rating') ?>">
    <?php for ($i = 5; $i >= 1; $i--): $id = $idp . '-' . $i; ?>
        <input type="radio" name="<?= e($name) ?>" id="<?= e($id) ?>" value="<?= $i ?>"<?= $value === $i ? ' checked' : '' ?><?= !empty($required) ? ' required' : '' ?>>
        <label for="<?= e($id) ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>"><span class="sr-only"><?= $i ?> star<?= $i > 1 ? 's' : '' ?></span></label>
    <?php endfor; ?>
    <?php if (!empty($allowZero)): $id = $idp . '-0'; ?>
        <input type="radio" name="<?= e($name) ?>" id="<?= e($id) ?>" value="0"<?= $value === 0 ? ' checked' : '' ?>>
        <label for="<?= e($id) ?>" class="star-zero">Not read</label>
    <?php endif; ?>
</div>
