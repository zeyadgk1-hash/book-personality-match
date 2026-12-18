<section class="container section">
    <div class="persona card">
        <div class="persona-main">
            <p class="eyebrow">Your reader type</p>
            <h1><?= e($archetype['name']) ?></h1>
            <p class="lead"><?= e($archetype['text']) ?></p>
            <p>
                <a class="btn btn-ghost btn-sm" href="<?= e(url('quiz.php')) ?>">Retake the quiz</a>
                <span class="muted">· based on <?= (int) $ratedCount ?> rating<?= $ratedCount === 1 ? '' : 's' ?> and your quiz answers</span>
            </p>
        </div>
        <div class="persona-traits">
            <?php partial('partials/trait_bars', ['traits' => $traits, 'values' => $traitVals]); ?>
        </div>
    </div>

    <div class="section-head">
        <h2>Books picked for you</h2>
        <p class="muted" data-rec-count><?= count($recs) ?> matches</p>
    </div>

    <?php if (!$recs): ?>
        <div class="empty">
            <p>You have rated every book in the library. Impressive! Check back when new books are added.</p>
            <a class="btn btn-primary" href="<?= e(url('books.php')) ?>">Browse books</a>
        </div>
    <?php else: ?>
        <?php if ($chips): ?>
            <div class="chip-filter" role="group" aria-label="Filter matches by genre" data-rec-filter>
                <button type="button" class="chip chip-btn is-active" data-genre="">All</button>
                <?php foreach ($chips as $gid => $gname): ?>
                    <button type="button" class="chip chip-btn" data-genre="<?= (int) $gid ?>"><?= e($gname) ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="rec-list" data-rec-list>
            <?php foreach ($recs as $b): partial('partials/rec_card', ['book' => $b]); endforeach; ?>
        </div>
        <p class="empty is-hidden" data-rec-empty>No matches in this genre. Try another one.</p>
    <?php endif; ?>
</section>
