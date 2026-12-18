<section class="container section">
    <header class="page-head">
        <h1>Browse books</h1>
        <p class="lead">Search the library, filter by genre or trope, and see what other readers think.</p>
    </header>

    <form id="filter-form" class="filters card" method="get" action="<?= e(url('books.php')) ?>" data-api="<?= e(url('api/books_search.php')) ?>">
        <div class="field grow">
            <label for="q">Search</label>
            <input type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Title or author" maxlength="100" autocomplete="off">
        </div>
        <div class="field">
            <label for="genre">Genre</label>
            <select id="genre" name="genre">
                <option value="">All genres</option>
                <?php foreach ($genres as $g): ?>
                    <option value="<?= (int) $g['id'] ?>"<?= (int) $g['id'] === $filters['genre'] ? ' selected' : '' ?>><?= e($g['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="trope">Trope</label>
            <select id="trope" name="trope">
                <option value="">All tropes</option>
                <?php foreach ($tropes as $t): ?>
                    <option value="<?= (int) $t['id'] ?>"<?= (int) $t['id'] === $filters['trope'] ? ' selected' : '' ?>><?= e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="sort">Sort by</label>
            <select id="sort" name="sort">
                <?php foreach (book_sort_options() as $key => $label): ?>
                    <option value="<?= e($key) ?>"<?= $filters['sort'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Search</button>
            <a class="btn btn-ghost" href="<?= e(url('books.php')) ?>">Reset</a>
        </div>
    </form>

    <div id="book-results" aria-live="polite">
        <?php partial('books/results', ['result' => $result, 'filters' => $filters, 'path' => 'books.php']); ?>
    </div>
</section>
