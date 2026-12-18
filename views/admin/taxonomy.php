<section class="container narrow section">
    <header class="page-head"><h1>Admin</h1></header>
    <?php partial('partials/admin_nav', ['adminTab' => $adminTab]); ?>

    <div class="card">
        <h2>Add <?= e(strtolower($meta['label'])) ?></h2>
        <form method="post" action="<?= e(url('admin/taxonomy.php?type=' . $type)) ?>" class="inline-add" data-validate novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <div class="field grow">
                <label for="new-name" class="sr-only"><?= e($meta['label']) ?> name</label>
                <input type="text" id="new-name" name="name" value="<?= e($newName) ?>" required maxlength="<?= (int) $meta['max'] ?>" placeholder="<?= e($meta['label']) ?> name">
                <p class="field-error" role="alert"><?= e($errors['name'] ?? '') ?></p>
            </div>
            <button type="submit" class="btn btn-primary">Add</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th><?= e($meta['label']) ?></th><th>Books</th><th class="actions-col">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td data-label="<?= e($meta['label']) ?>">
                        <form method="post" action="<?= e(url('admin/taxonomy.php?type=' . $type)) ?>" class="inline-add" data-validate novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="rename">
                            <input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
                            <label class="sr-only" for="n-<?= (int) $it['id'] ?>">Rename <?= e($it['name']) ?></label>
                            <input type="text" id="n-<?= (int) $it['id'] ?>" name="name" value="<?= e($it['name']) ?>" required maxlength="<?= (int) $meta['max'] ?>">
                            <button type="submit" class="btn btn-ghost btn-sm">Rename</button>
                        </form>
                    </td>
                    <td data-label="Books"><?= (int) $it['book_count'] ?></td>
                    <td data-label="Actions" class="actions-col">
                        <form method="post" action="<?= e(url('admin/taxonomy.php?type=' . $type)) ?>" class="inline-form" data-confirm="Delete &quot;<?= e($it['name']) ?>&quot;? It will be removed from <?= (int) $it['book_count'] ?> book(s) and from readers' quiz answers.">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
                            <button type="submit" class="btn btn-danger-ghost btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
