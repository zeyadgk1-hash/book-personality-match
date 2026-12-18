<section class="container auth-wrap">
    <div class="card auth-card">
        <h1>Welcome back</h1>
        <p class="muted">Log in to see your matches and manage your reviews.</p>

        <?php if (!empty($errors['form'])): ?>
            <div class="alert alert-error" role="alert"><span><?= e($errors['form']) ?></span></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('login.php')) ?>" data-validate novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required maxlength="190" autocomplete="email" autofocus>
                <p class="field-error" role="alert"></p>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-with-btn">
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                    <button type="button" class="btn btn-ghost btn-sm" data-toggle-password="#password">Show</button>
                </div>
                <p class="field-error" role="alert"></p>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Log in</button>
        </form>

        <p class="center-text muted">New here? <a href="<?= e(url('register.php')) ?>">Create an account</a></p>
        <p class="center-text hint">Demo: <code>sara@example.com</code> / <code>Reader@123</code></p>
    </div>
</section>
