<section class="container section">
    <header class="page-head"><h1>Admin</h1></header>
    <?php partial('partials/admin_nav', ['adminTab' => $adminTab]); ?>

    <p class="results-count">Showing the latest <?= count($reviews) ?> review<?= count($reviews) === 1 ? '' : 's' ?></p>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Book</th><th>Reader</th><th>Rating</th><th>Review</th><th>Date</th><th class="actions-col">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($reviews as $r): ?>
                <tr>
                    <td data-label="Book"><a href="<?= e(url('book.php?id=' . (int) $r['book_id'])) ?>"><?= e($r['title']) ?></a></td>
                    <td data-label="Reader"><?= e($r['user_name']) ?><br><span class="muted"><?= e($r['user_email']) ?></span></td>
                    <td data-label="Rating"><?= stars_html($r['rating']) ?></td>
                    <td data-label="Review" class="wrap"><?= $r['comment'] ? e($r['comment']) : '<span class="muted">(rating only)</span>' ?></td>
                    <td data-label="Date"><?= e(fmt_date($r['updated_at'])) ?></td>
                    <td data-label="Actions" class="actions-col">
                        <form method="post" action="<?= e(url('admin/reviews.php')) ?>" class="inline-form" data-confirm="Delete this review?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <button type="submit" class="btn btn-danger-ghost btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$reviews): ?><tr><td colspan="6" class="muted">No reviews yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
