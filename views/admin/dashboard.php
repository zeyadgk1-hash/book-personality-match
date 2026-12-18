<section class="container section">
    <header class="page-head"><h1>Admin</h1></header>
    <?php partial('partials/admin_nav', ['adminTab' => $adminTab]); ?>

    <div class="stat-grid">
        <?php foreach ($counts as $label => $n): ?>
            <div class="stat card"><strong><?= (int) $n ?></strong><span><?= e($label) ?></span></div>
        <?php endforeach; ?>
    </div>

    <div class="two-col">
        <div class="card">
            <div class="section-head"><h2>Latest reviews</h2><a href="<?= e(url('admin/reviews.php')) ?>">Moderate &rarr;</a></div>
            <?php if (!$latest): ?><p class="muted">No reviews yet.</p><?php else: ?>
                <ul class="mini-list">
                    <?php foreach ($latest as $r): ?>
                        <li>
                            <strong><?= e($r['user_name']) ?></strong> on
                            <a href="<?= e(url('book.php?id=' . (int) $r['book_id'])) ?>"><?= e($r['title']) ?></a>
                            <?= stars_html($r['rating']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        <div class="card">
            <div class="section-head"><h2>Top rated books</h2><a href="<?= e(url('admin/books.php')) ?>">Manage &rarr;</a></div>
            <ul class="mini-list">
                <?php foreach ($topBooks as $b): ?>
                    <li>
                        <a href="<?= e(url('book.php?id=' . (int) $b['id'])) ?>"><strong><?= e($b['title']) ?></strong></a>
                        <?= stars_html($b['avg_rating'] ?? 0) ?>
                        <span class="muted"><?= e(fmt_rating($b['avg_rating'])) ?> (<?= (int) $b['review_count'] ?>)</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
