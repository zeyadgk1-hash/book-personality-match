<section class="container section">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?= e(url('books.php')) ?>">&larr; All books</a></nav>

    <div class="book-detail">
        <div class="book-detail-cover">
            <?php partial('partials/book_cover', ['book' => $book, 'size' => 'lg']); ?>
        </div>

        <div class="book-detail-main">
            <h1><?= e($book['title']) ?></h1>
            <p class="lead">by <?= e($book['author']) ?></p>

            <p class="meta">
                <?php if ($book['publication_year']): ?><span><?= (int) $book['publication_year'] ?></span><?php endif; ?>
                <?php if ($book['pages']): ?><span><?= (int) $book['pages'] ?> pages</span><?php endif; ?>
            </p>

            <p class="rating-line big">
                <?php if ((int) $book['review_count'] > 0): ?>
                    <?= stars_html($book['avg_rating']) ?>
                    <strong><?= e(fmt_rating($book['avg_rating'])) ?></strong>
                    <span class="muted">from <?= (int) $book['review_count'] ?> review<?= (int) $book['review_count'] === 1 ? '' : 's' ?></span>
                <?php else: ?>
                    <span class="muted">No reviews yet. Be the first!</span>
                <?php endif; ?>
            </p>

            <?php if ($book['genres']): ?>
                <ul class="chips" aria-label="Genres">
                    <?php foreach ($book['genres'] as $g): ?>
                        <li><a class="chip" href="<?= e(url('books.php?genre=' . (int) $g['id'])) ?>"><?= e($g['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php if ($book['tropes']): ?>
                <ul class="chips chips-soft" aria-label="Tropes">
                    <?php foreach ($book['tropes'] as $t): ?>
                        <li><a class="chip chip-soft" href="<?= e(url('books.php?trope=' . (int) $t['id'])) ?>"><?= e($t['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <p class="description"><?= nl2br(e($book['description'])) ?></p>

            <?php if ($match): ?>
                <div class="match-box">
                    <div class="match-ring" style="--pct:<?= (int) $match['match'] ?>" role="img" aria-label="<?= (int) $match['match'] ?> percent match">
                        <span><?= (int) $match['match'] ?><small>%</small></span>
                    </div>
                    <div>
                        <strong>Your personality match</strong>
                        <?php if ($match['reasons']): ?>
                            <ul class="reasons">
                                <?php foreach ($match['reasons'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            <?php elseif (is_logged_in()): ?>
                <p class="alert alert-info"><span><a href="<?= e(url('quiz.php')) ?>">Take the quiz</a> to see how well this book matches you.</span></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="two-col">
        <div class="card">
            <h2>Reading experience</h2>
            <?php if ($book['traits']): ?>
                <?php partial('partials/trait_bars', [
                    'traits'       => $traits,
                    'values'       => $book['traits'],
                    'compare'      => $userTraits,
                    'primaryLabel' => 'This book',
                    'compareLabel' => 'You',
                ]); ?>
            <?php else: ?>
                <p class="muted">No personality data for this book yet.</p>
            <?php endif; ?>
        </div>

        <div class="card" id="write-review">
            <h2><?= $hasMine ? 'Your review' : 'Write a review' ?></h2>
            <?php if (!is_logged_in()): ?>
                <p><a href="<?= e(url('login.php?next=' . rawurlencode('book.php?id=' . (int) $book['id']))) ?>">Log in</a> or <a href="<?= e(url('register.php')) ?>">create an account</a> to rate and review this book.</p>
            <?php else: ?>
                <form method="post" action="<?= e(url('book.php?id=' . (int) $book['id'])) ?>#write-review" data-validate novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="save">

                    <fieldset class="field">
                        <legend>Your rating</legend>
                        <?php partial('partials/star_input', ['name' => 'rating', 'idp' => 'review-rating', 'value' => $form['rating'], 'label' => 'Your rating', 'required' => true]); ?>
                        <p class="field-error" role="alert"><?= e($errors['rating'] ?? '') ?></p>
                    </fieldset>

                    <div class="field">
                        <label for="comment">Review <span class="muted">(optional)</span></label>
                        <textarea id="comment" name="comment" rows="5" maxlength="1000" data-counter="#comment-count" placeholder="What did you think?"><?= e($form['comment']) ?></textarea>
                        <p class="hint"><span id="comment-count">0</span> / 1000</p>
                        <p class="field-error" role="alert"><?= e($errors['comment'] ?? '') ?></p>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><?= $hasMine ? 'Update review' : 'Post review' ?></button>
                    </div>
                </form>

                <?php if ($hasMine): ?>
                    <form method="post" action="<?= e(url('book.php?id=' . (int) $book['id'])) ?>" class="inline-form" data-confirm="Delete your review of this book?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="btn btn-danger-ghost btn-sm">Delete my review</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <section id="reviews" class="reviews">
        <h2>Reader reviews <span class="muted">(<?= count($reviews) ?>)</span></h2>
        <?php if (!$reviews): ?>
            <p class="empty">No reviews yet.</p>
        <?php else: ?>
            <ul class="review-list">
                <?php foreach ($reviews as $r): ?>
                    <li class="review">
                        <span class="avatar" aria-hidden="true"><?= e(initial($r['user_name'])) ?></span>
                        <div class="review-body">
                            <p class="review-head">
                                <strong><?= e($r['user_name']) ?></strong>
                                <?php if (is_logged_in() && (int) $r['user_id'] === (int) current_user()['id']): ?><span class="badge">You</span><?php endif; ?>
                                <?= stars_html($r['rating']) ?>
                                <span class="muted"><?= e(fmt_date($r['updated_at'])) ?></span>
                            </p>
                            <?php if ($r['comment'] !== null && $r['comment'] !== ''): ?>
                                <p><?= nl2br(e($r['comment'])) ?></p>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <?php if ($related): ?>
        <section class="section-tight">
            <h2>More like this</h2>
            <div class="book-grid">
                <?php foreach ($related as $b): partial('partials/book_card', ['book' => $b]); endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</section>
