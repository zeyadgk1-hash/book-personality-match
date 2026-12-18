<article class="book-card">
    <a class="book-card-cover" href="<?= e(url('book.php?id=' . (int) $book['id'])) ?>" tabindex="-1">
        <?php partial('partials/book_cover', ['book' => $book]); ?>
    </a>
    <div class="book-card-body">
        <h3 class="book-card-title"><a href="<?= e(url('book.php?id=' . (int) $book['id'])) ?>"><?= e($book['title']) ?></a></h3>
        <p class="muted"><?= e($book['author']) ?><?= $book['publication_year'] ? ' · ' . (int) $book['publication_year'] : '' ?></p>
        <p class="rating-line">
            <?php if ((int) $book['review_count'] > 0): ?>
                <?= stars_html($book['avg_rating']) ?>
                <span class="rating-num"><?= e(fmt_rating($book['avg_rating'])) ?></span>
                <span class="muted">(<?= (int) $book['review_count'] ?>)</span>
            <?php else: ?>
                <span class="muted">No reviews yet</span>
            <?php endif; ?>
        </p>
        <?php if (!empty($book['genres'])): ?>
            <ul class="chips" aria-label="Genres">
                <?php foreach (array_slice($book['genres'], 0, 3) as $g): ?>
                    <li class="chip"><?= e($g['name']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</article>
