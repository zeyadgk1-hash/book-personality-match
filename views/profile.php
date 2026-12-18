<section class="container section">
    <header class="page-head">
        <h1>My profile</h1>
        <p class="muted">Signed in as <strong><?= e($user['email']) ?></strong> · member since <?= e(fmt_date($user['created_at'])) ?></p>
    </header>

    <div class="two-col">
        <div class="stack">
            <div class="card">
                <h2>Reading personality</h2>
                <?php if ($hasQuiz): ?>
                    <p class="persona-name"><?= e($archetype['name']) ?></p>
                    <p><?= e($archetype['text']) ?></p>
                    <?php partial('partials/trait_bars', ['traits' => $traits, 'values' => $traitVals]); ?>
                    <?php if ($genreNames): ?>
                        <p class="label">Favorite genres</p>
                        <ul class="chips"><?php foreach ($genreNames as $n): ?><li class="chip"><?= e($n) ?></li><?php endforeach; ?></ul>
                    <?php endif; ?>
                    <?php if ($tropeNames): ?>
                        <p class="label">Favorite tropes</p>
                        <ul class="chips chips-soft"><?php foreach ($tropeNames as $n): ?><li class="chip chip-soft"><?= e($n) ?></li><?php endforeach; ?></ul>
                    <?php endif; ?>
                    <p><a class="btn btn-ghost btn-sm" href="<?= e(url('quiz.php')) ?>">Retake the quiz</a>
                       <a class="btn btn-primary btn-sm" href="<?= e(url('recommendations.php')) ?>">See my matches</a></p>
                <?php else: ?>
                    <p class="muted">You have not taken the quiz yet.</p>
                    <p><a class="btn btn-primary" href="<?= e(url('quiz.php')) ?>">Take the quiz</a></p>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2>My reviews <span class="muted">(<?= count($myReviews) ?>)</span></h2>
                <?php if (!$myReviews): ?>
                    <p class="muted">You have not reviewed any books yet.</p>
                <?php else: ?>
                    <ul class="mini-list">
                        <?php foreach ($myReviews as $r): ?>
                            <li>
                                <a href="<?= e(url('book.php?id=' . (int) $r['book_id'])) ?>"><strong><?= e($r['title']) ?></strong></a>
                                <span class="muted">by <?= e($r['author']) ?></span>
                                <?= stars_html($r['rating']) ?>
                                <a class="small" href="<?= e(url('book.php?id=' . (int) $r['book_id'] . '#write-review')) ?>">Edit</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <h2>Account details</h2>
                <form method="post" action="<?= e(url('profile.php')) ?>" data-validate novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="profile">
                    <div class="field">
                        <label for="p-name">Name</label>
                        <input type="text" id="p-name" name="name" value="<?= e($values['name']) ?>" required minlength="2" maxlength="60">
                        <p class="field-error" role="alert"><?= e($errors['profile']['name'] ?? '') ?></p>
                    </div>
                    <div class="field">
                        <label for="p-email">Email</label>
                        <input type="email" id="p-email" name="email" value="<?= e($values['email']) ?>" required maxlength="190">
                        <p class="field-error" role="alert"><?= e($errors['profile']['email'] ?? '') ?></p>
                    </div>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </form>
            </div>

            <div class="card">
                <h2>Change password</h2>
                <form method="post" action="<?= e(url('profile.php')) ?>" data-validate novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="password">
                    <div class="field">
                        <label for="current_password">Current password</label>
                        <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
                        <p class="field-error" role="alert"><?= e($errors['password']['current_password'] ?? '') ?></p>
                    </div>
                    <div class="field">
                        <label for="new_password">New password</label>
                        <input type="password" id="new_password" name="new_password" required minlength="8" maxlength="72" autocomplete="new-password" data-password-rule data-strength="#new-strength">
                        <div class="strength" id="new-strength" aria-hidden="true"><span></span></div>
                        <p class="field-error" role="alert"><?= e($errors['password']['new_password'] ?? '') ?></p>
                    </div>
                    <div class="field">
                        <label for="new_password_confirm">Confirm new password</label>
                        <input type="password" id="new_password_confirm" name="new_password_confirm" required autocomplete="new-password" data-match="#new_password">
                        <p class="field-error" role="alert"><?= e($errors['password']['new_password_confirm'] ?? '') ?></p>
                    </div>
                    <button type="submit" class="btn btn-primary">Update password</button>
                </form>
            </div>

            <div class="card card-danger">
                <h2>Delete account</h2>
                <p class="muted">This permanently removes your account, quiz answers and reviews.</p>
                <form method="post" action="<?= e(url('profile.php')) ?>" data-validate novalidate data-confirm="Delete your account permanently? This cannot be undone.">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <div class="field">
                        <label for="delete_password">Confirm with your password</label>
                        <input type="password" id="delete_password" name="delete_password" required autocomplete="current-password">
                        <p class="field-error" role="alert"><?= e($errors['delete']['delete_password'] ?? '') ?></p>
                    </div>
                    <button type="submit" class="btn btn-danger">Delete my account</button>
                </form>
            </div>
        </div>
    </div>
</section>
