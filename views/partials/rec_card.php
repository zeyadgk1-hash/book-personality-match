<?php $gids = implode(',', array_map(function ($g) { return (int) $g['id']; }, $book['genres'])); ?>
<article class="rec-card" data-genres="<?= e($gids) ?>">
    <a class="rec-cover" href="<?= e(url('book.php?id=' . (int) $book['id'])) ?>" tabindex="-1">
        <?php partial('partials/book_cover', ['book' => $book]); ?>
    </a>
    <div class="rec-body">
        <div class="rec-top">
            <div>
                <h3 class="rec-title"><a href="<?= e(url('book.php?id=' . (int) $book['id'])) ?>"><?= e($book['title']) ?></a></h3>
                <p class="muted"><?= e($book['author']) ?></p>
            </div>
            <div class="match-ring" style="--pct:<?= (int) $book['match'] ?>" role="img" aria-label="<?= (int) $book['match'] ?> percent match">
                <span><?= (int) $book['match'] ?><small>%</small></span>
            </div>
        </div>

        <p class="rating-line">
            <?php if ((int) $book['review_count'] > 0): ?>
                <?= stars_html($book['avg_rating']) ?>
                <span class="rating-num"><?= e(fmt_rating($book['avg_rating'])) ?></span>
                <span class="muted">(<?= (int) $book['review_count'] ?>)</span>
            <?php else: ?>
                <span class="muted">No reviews yet</span>
            <?php endif; ?>
        </p>

        <?php if ($book['reasons']): ?>
            <ul class="reasons">
                <?php foreach ($book['reasons'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <details class="breakdown">
            <summary>How is this score calculated?</summary>
            <?php foreach ($book['breakdown'] as $label => $val): ?>
                <div class="bar-row">
                    <span><?= e($label) ?></span>
                    <div class="bar"><div class="bar-fill" style="width:<?= (int) $val ?>%"></div></div>
                    <span class="bar-val"><?= (int) $val ?>%</span>
                </div>
            <?php endforeach; ?>
        </details>
    </div>
</article>
