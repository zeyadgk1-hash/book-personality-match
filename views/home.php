<section class="hero">
    <div class="container hero-inner">
        <div class="hero-copy">
            <p class="eyebrow">Your reading personality, decoded</p>
            <h1>Find books that match <em>how you read</em>.</h1>
            <p class="lead">Tell us the genres and tropes you love and how you like a story to feel. We turn your answers into a reader profile and recommend books that fit it.</p>
            <div class="hero-actions">
                <?php if (is_logged_in()): ?>
                    <a class="btn btn-primary btn-lg" href="<?= e(url('quiz.php')) ?>">Take the quiz</a>
                    <a class="btn btn-ghost btn-lg" href="<?= e(url('recommendations.php')) ?>">See my matches</a>
                <?php else: ?>
                    <a class="btn btn-primary btn-lg" href="<?= e(url('register.php')) ?>">Get my matches</a>
                    <a class="btn btn-ghost btn-lg" href="<?= e(url('books.php')) ?>">Browse the library</a>
                <?php endif; ?>
            </div>
            <ul class="hero-stats">
                <li><strong><?= (int) $stats['books'] ?></strong> books</li>
                <li><strong><?= (int) $stats['readers'] ?></strong> readers</li>
                <li><strong><?= (int) $stats['reviews'] ?></strong> reviews</li>
            </ul>
        </div>
        <div class="hero-art" aria-hidden="true">
            <?php foreach (array_slice($top, 0, 3) as $i => $b): ?>
                <div class="hero-book hero-book-<?= $i + 1 ?>"><?php partial('partials/book_cover', ['book' => $b]); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($picks): ?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Picked for you</h2>
            <a href="<?= e(url('recommendations.php')) ?>">All my matches &rarr;</a>
        </div>
        <div class="rec-list rec-list-compact">
            <?php foreach ($picks as $b): partial('partials/rec_card', ['book' => $b]); endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-alt">
    <div class="container">
        <h2 class="center-text">How it works</h2>
        <ol class="steps">
            <li>
                <span class="step-num">1</span>
                <h3>Answer the quiz</h3>
                <p>Pick your favorite genres and tropes, then tell us about pace, mood, depth and emotion in five quick questions.</p>
            </li>
            <li>
                <span class="step-num">2</span>
                <h3>Meet your reader type</h3>
                <p>Your answers become a personality profile, from The Detective to The Dreamer.</p>
            </li>
            <li>
                <span class="step-num">3</span>
                <h3>Get matched</h3>
                <p>Every book gets a match score for you. Rate what you have read and the suggestions get sharper.</p>
            </li>
        </ol>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Top rated by readers</h2>
            <a href="<?= e(url('books.php?sort=rating')) ?>">Browse all &rarr;</a>
        </div>
        <div class="book-grid">
            <?php foreach ($top as $b): partial('partials/book_card', ['book' => $b]); endforeach; ?>
        </div>
    </div>
</section>
