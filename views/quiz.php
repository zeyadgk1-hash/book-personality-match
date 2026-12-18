<?php
$selGenres = array_map('intval', $values['genres']);
$selTropes = array_map('intval', $values['tropes']);
?>
<section class="container narrow section">
    <header class="page-head">
        <h1>Your reading personality quiz</h1>
        <p class="lead">Four short steps. There are no wrong answers: just tell us what you enjoy.</p>
    </header>

    <?php if ($errors): ?>
        <div class="alert alert-error" role="alert"><span>Please fix the highlighted parts of the quiz and submit again.</span></div>
    <?php endif; ?>

    <form id="quiz-form" class="quiz card" method="post" action="<?= e(url('quiz.php')) ?>" data-validate data-quiz novalidate>
        <?= csrf_field() ?>

        <div class="quiz-progress" aria-hidden="true"><div class="quiz-progress-bar"></div></div>
        <p class="quiz-stepper" data-step-label aria-live="polite"></p>

        <!-- Step 1: genres -->
        <section class="quiz-step" data-step-title="Genres">
            <h2>1. Which genres do you reach for?</h2>
            <p class="hint">Pick 1 to <?= (int) $maxGenres ?>.</p>
            <fieldset class="field chip-group" data-min="1" data-max="<?= (int) $maxGenres ?>" data-name="genre">
                <legend class="sr-only">Favorite genres</legend>
                <?php foreach ($genres as $g): ?>
                    <label class="chip-check">
                        <input type="checkbox" name="genres[]" value="<?= (int) $g['id'] ?>"<?= in_array((int) $g['id'], $selGenres, true) ? ' checked' : '' ?>>
                        <span><?= e($g['name']) ?></span>
                    </label>
                <?php endforeach; ?>
                <p class="field-error" role="alert"><?= e($errors['genres'] ?? '') ?></p>
            </fieldset>
        </section>

        <!-- Step 2: tropes -->
        <section class="quiz-step" data-step-title="Tropes">
            <h2>2. Which tropes make you happy?</h2>
            <p class="hint">Pick 1 to <?= (int) $maxTropes ?>. Tropes are the familiar story ingredients readers love.</p>
            <fieldset class="field chip-group" data-min="1" data-max="<?= (int) $maxTropes ?>" data-name="trope">
                <legend class="sr-only">Favorite tropes</legend>
                <?php foreach ($tropes as $t): ?>
                    <label class="chip-check">
                        <input type="checkbox" name="tropes[]" value="<?= (int) $t['id'] ?>"<?= in_array((int) $t['id'], $selTropes, true) ? ' checked' : '' ?>>
                        <span><?= e($t['name']) ?></span>
                    </label>
                <?php endforeach; ?>
                <p class="field-error" role="alert"><?= e($errors['tropes'] ?? '') ?></p>
            </fieldset>
        </section>

        <!-- Step 3: personality -->
        <section class="quiz-step" data-step-title="Personality">
            <h2>3. How do you like your stories?</h2>
            <p class="hint">Choose a point on each scale: 1 is the left side, 5 is the right side.</p>
            <?php if (!empty($errors['traits'])): ?>
                <p class="field-error is-visible" role="alert"><?= e($errors['traits']) ?></p>
            <?php endif; ?>
            <?php foreach ($traits as $t): $tid = (int) $t['id']; $cur = (int) ($values['traits'][$tid] ?? 0); ?>
                <fieldset class="field scale">
                    <legend><?= e($t['question']) ?></legend>
                    <div class="scale-row">
                        <span class="scale-end"><?= e($t['low_label']) ?></span>
                        <div class="scale-radios">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <label class="scale-opt">
                                    <input type="radio" name="traits[<?= $tid ?>]" value="<?= $i ?>"<?= $cur === $i ? ' checked' : '' ?> required>
                                    <span><?= $i ?></span>
                                </label>
                            <?php endfor; ?>
                        </div>
                        <span class="scale-end"><?= e($t['high_label']) ?></span>
                    </div>
                    <p class="field-error" role="alert"></p>
                </fieldset>
            <?php endforeach; ?>
        </section>

        <!-- Step 4: ratings -->
        <section class="quiz-step" data-step-title="Your ratings">
            <h2>4. Rate books you have already read</h2>
            <p class="hint">Optional, but it makes your matches much sharper. Skip anything you have not read.</p>
            <div class="rate-grid">
                <?php foreach ($ratingBooks as $b): $bid = (int) $b['id']; ?>
                    <div class="rate-item">
                        <?php partial('partials/book_cover', ['book' => $b, 'size' => 'sm']); ?>
                        <div class="rate-info">
                            <strong><?= e($b['title']) ?></strong>
                            <span class="muted"><?= e($b['author']) ?></span>
                            <?php partial('partials/star_input', [
                                'name'      => 'ratings[' . $bid . ']',
                                'idp'       => 'rate-' . $bid,
                                'value'     => (int) ($values['ratings'][$bid] ?? 0),
                                'label'     => 'Your rating for ' . $b['title'],
                                'allowZero' => true,
                            ]); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="quiz-nav">
            <button type="button" class="btn btn-ghost" data-prev>Back</button>
            <button type="button" class="btn btn-primary" data-next>Next</button>
            <button type="submit" class="btn btn-primary" data-submit>See my matches</button>
        </div>
    </form>
</section>
