<?php
/**
 * Shows each personality dimension as a track with a marker.
 * Vars: $traits, $values [trait_id => 1..5] (primary marker),
 *       optional $compare [trait_id => 1..5] (second hollow marker),
 *       optional $primaryLabel / $compareLabel
 */
$compare = $compare ?? [];
?>
<div class="trait-bars">
    <?php foreach ($traits as $t): $tid = (int) $t['id'];
        $v = $values[$tid] ?? null;
        if ($v === null) { continue; }
        $pos = (($v - 1) / 4) * 100;
        $c = $compare[$tid] ?? null;
    ?>
        <div class="trait-row">
            <div class="trait-labels">
                <span><?= e($t['low_label']) ?></span>
                <span class="trait-name"><?= e($t['name']) ?></span>
                <span><?= e($t['high_label']) ?></span>
            </div>
            <div class="trait-track" role="img" aria-label="<?= e($t['name']) ?>: <?= e(round($v, 1)) ?> out of 5">
                <span class="trait-dot trait-dot-primary" style="left:<?= round($pos, 1) ?>%"></span>
                <?php if ($c !== null): ?>
                    <span class="trait-dot trait-dot-compare" style="left:<?= round((($c - 1) / 4) * 100, 1) ?>%"></span>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if ($compare): ?>
        <p class="trait-legend"><span class="trait-dot trait-dot-primary"></span> <?= e($primaryLabel ?? 'This book') ?>
            <span class="trait-dot trait-dot-compare"></span> <?= e($compareLabel ?? 'You') ?></p>
    <?php endif; ?>
</div>
