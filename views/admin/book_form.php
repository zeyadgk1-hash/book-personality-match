<section class="container narrow section">
    <header class="page-head"><h1><?= $book ? 'Edit book' : 'Add a book' ?></h1></header>
    <?php partial('partials/admin_nav', ['adminTab' => $adminTab]); ?>

    <form class="card" method="post" action="<?= e(url('admin/book_edit.php' . ($book ? '?id=' . (int) $book['id'] : ''))) ?>" data-validate novalidate>
        <?= csrf_field() ?>

        <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= e($form['title']) ?>" required maxlength="200">
            <p class="field-error" role="alert"><?= e($errors['title'] ?? '') ?></p>
        </div>
        <div class="field">
            <label for="author">Author</label>
            <input type="text" id="author" name="author" value="<?= e($form['author']) ?>" required maxlength="120">
            <p class="field-error" role="alert"><?= e($errors['author'] ?? '') ?></p>
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" required minlength="10" maxlength="2000" data-counter="#desc-count"><?= e($form['description']) ?></textarea>
            <p class="hint"><span id="desc-count">0</span> / 2000</p>
            <p class="field-error" role="alert"><?= e($errors['description'] ?? '') ?></p>
        </div>

        <div class="grid-3">
            <div class="field">
                <label for="publication_year">Year</label>
                <input type="number" id="publication_year" name="publication_year" value="<?= e($form['publication_year']) ?>" min="1000" max="<?= (int) date('Y') + 1 ?>">
                <p class="field-error" role="alert"><?= e($errors['publication_year'] ?? '') ?></p>
            </div>
            <div class="field">
                <label for="pages">Pages</label>
                <input type="number" id="pages" name="pages" value="<?= e($form['pages']) ?>" min="1" max="9999">
                <p class="field-error" role="alert"><?= e($errors['pages'] ?? '') ?></p>
            </div>
            <div class="field">
                <label for="cover_color">Cover color</label>
                <input type="color" id="cover_color" name="cover_color" value="<?= e(valid_hex($form['cover_color']) ? $form['cover_color'] : '#8e3b46') ?>">
                <p class="field-error" role="alert"><?= e($errors['cover_color'] ?? '') ?></p>
            </div>
        </div>

        <fieldset class="field chip-group" data-min="1" data-name="genre">
            <legend>Genres <span class="muted">(at least one)</span></legend>
            <?php foreach ($genres as $g): ?>
                <label class="chip-check">
                    <input type="checkbox" name="genres[]" value="<?= (int) $g['id'] ?>"<?= in_array((int) $g['id'], $form['genre_ids'], true) ? ' checked' : '' ?>>
                    <span><?= e($g['name']) ?></span>
                </label>
            <?php endforeach; ?>
            <p class="field-error" role="alert"><?= e($errors['genres'] ?? '') ?></p>
        </fieldset>

        <fieldset class="field chip-group">
            <legend>Tropes</legend>
            <?php foreach ($tropes as $t): ?>
                <label class="chip-check">
                    <input type="checkbox" name="tropes[]" value="<?= (int) $t['id'] ?>"<?= in_array((int) $t['id'], $form['trope_ids'], true) ? ' checked' : '' ?>>
                    <span><?= e($t['name']) ?></span>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <fieldset class="field">
            <legend>Reading experience <span class="muted">(1 = left, 5 = right)</span></legend>
            <div class="grid-2">
                <?php foreach ($traits as $t): $tid = (int) $t['id']; $cur = (int) ($form['traits'][$tid] ?? 0); ?>
                    <div class="field">
                        <label for="trait-<?= $tid ?>"><?= e($t['name']) ?>: <?= e($t['low_label']) ?> &harr; <?= e($t['high_label']) ?></label>
                        <select id="trait-<?= $tid ?>" name="traits[<?= $tid ?>]" required>
                            <option value="">Choose…</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>"<?= $cur === $i ? ' selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                        <p class="field-error" role="alert"></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="field-error" role="alert"><?= e($errors['traits'] ?? '') ?></p>
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $book ? 'Save changes' : 'Add book' ?></button>
            <a class="btn btn-ghost" href="<?= e(url('admin/books.php')) ?>">Cancel</a>
        </div>
    </form>
</section>
