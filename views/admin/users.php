<section class="container section">
    <header class="page-head"><h1>Admin</h1></header>
    <?php partial('partials/admin_nav', ['adminTab' => $adminTab]); ?>

    <form class="filters card" method="get" action="<?= e(url('admin/users.php')) ?>">
        <div class="field grow">
            <label for="q">Search users</label>
            <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Name or email">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Search</button>
            <a class="btn btn-ghost" href="<?= e(url('admin/users.php')) ?>">Reset</a>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>User</th><th>Role</th><th>Quiz</th><th>Reviews</th><th>Joined</th><th class="actions-col">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): $self = (int) $u['id'] === $meId; ?>
                <tr>
                    <td data-label="User"><strong><?= e($u['name']) ?></strong><?= $self ? ' <span class="badge">You</span>' : '' ?><br><span class="muted"><?= e($u['email']) ?></span></td>
                    <td data-label="Role"><span class="badge <?= $u['role'] === 'admin' ? 'badge-accent' : '' ?>"><?= e($u['role']) ?></span></td>
                    <td data-label="Quiz"><?= (int) $u['quiz_answers'] > 0 ? 'Done' : '–' ?></td>
                    <td data-label="Reviews"><?= (int) $u['review_count'] ?></td>
                    <td data-label="Joined"><?= e(fmt_date($u['created_at'])) ?></td>
                    <td data-label="Actions" class="actions-col">
                        <?php if (!$self): ?>
                            <form method="post" action="<?= e(url('admin/users.php')) ?>" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="role">
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <input type="hidden" name="role" value="<?= $u['role'] === 'admin' ? 'user' : 'admin' ?>">
                                <button type="submit" class="btn btn-ghost btn-sm"><?= $u['role'] === 'admin' ? 'Make reader' : 'Make admin' ?></button>
                            </form>
                            <form method="post" action="<?= e(url('admin/users.php')) ?>" class="inline-form" data-confirm="Delete &quot;<?= e($u['name']) ?>&quot; and all of their reviews?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit" class="btn btn-danger-ghost btn-sm">Delete</button>
                            </form>
                        <?php else: ?><span class="muted">–</span><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?><tr><td colspan="6" class="muted">No users found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
