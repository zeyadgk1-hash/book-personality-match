<section class="container section">
    <header class="page-head row-between">
        <h1>Admin</h1>
        <a class="btn btn-primary" href="<?= e(url('admin/book_edit.php')) ?>">+ Add book</a>
    </header>
    <?php partial('partials/admin_nav', ['adminTab' => $adminTab]); ?>

    <form class="filters card" method="get" action="<?= e(url('admin/books.php')) ?>">
        <div class="field grow">
            <label for="q">Search books</label>
            <input type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Title or author">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Search</button>
            <a class="btn btn-ghost" href="<?= e(url('admin/books.php')) ?>">Reset</a>
        </div>
    </form>

    <p class="results-count"><?= (int) $result['pager']['total'] ?> book<?= $result['pager']['total'] === 1 ? '' : 's' ?></p>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Book</th><th>Genres</th><th>Year</th><th>Rating</th><th class="actions-col">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($result['items'] as $b): ?>
                <tr>
                    <td data-label="Book">
                        <a href="<?= e(url('book.php?id=' . (int) $b['id'])) ?>"><strong><?= e($b['title']) ?></strong></a><br>
                        <span class="muted"><?= e($b['author']) ?></span>
                    </td>
                    <td data-label="Genres"><?= e(implode(', ', array_column($b['genres'], 'name'))) ?></td>
                    <td data-label="Year"><?= $b['publication_year'] ? (int) $b['publication_year'] : '–' ?></td>
                    <td data-label="Rating"><?= e(fmt_rating($b['avg_rating'])) ?> <span class="muted">(<?= (int) $b['review_count'] ?>)</span></td>
                    <td data-label="Actions" class="actions-col">
                        <a class="btn btn-ghost btn-sm" href="<?= e(url('admin/book_edit.php?id=' . (int) $b['id'])) ?>">Edit</a>
                        <form method="post" action="<?= e(url('admin/books.php')) ?>" class="inline-form" data-confirm="Delete &quot;<?= e($b['title']) ?>&quot; and all of its reviews?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                            <button type="submit" class="btn btn-danger-ghost btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$result['items']): ?><tr><td colspan="5" class="muted">No books found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php partial('partials/pagination', ['pager' => $result['pager'], 'path' => 'admin/books.php', 'query' => ['q' => $filters['q']]]); ?>
</section>
