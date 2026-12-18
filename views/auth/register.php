<section class="container auth-wrap">
    <div class="card auth-card">
        <h1>Create your account</h1>
        <p class="muted">Join to take the quiz, save your reading personality and review books.</p>

        <form method="post" action="<?= e(url('register.php')) ?>" data-validate novalidate>
            <?= csrf_field() ?>

            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?= e($values['name']) ?>" required minlength="2" maxlength="60" autocomplete="name"<?= isset($errors['name']) ? ' aria-invalid="true"' : '' ?>>
                <p class="field-error" role="alert"><?= e($errors['name'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($values['email']) ?>" required maxlength="190" autocomplete="email"<?= isset($errors['email']) ? ' aria-invalid="true"' : '' ?>>
                <p class="field-error" role="alert"><?= e($errors['email'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-with-btn">
                    <input type="password" id="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password" data-password-rule data-strength="#pw-strength"<?= isset($errors['password']) ? ' aria-invalid="true"' : '' ?>>
                    <button type="button" class="btn btn-ghost btn-sm" data-toggle-password="#password">Show</button>
                </div>
                <div class="strength" id="pw-strength" aria-hidden="true"><span></span></div>
                <p class="hint">At least 8 characters with a letter and a number.</p>
                <p class="field-error" role="alert"><?= e($errors['password'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="password_confirm">Confirm password</label>
                <input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password" data-match="#password"<?= isset($errors['password_confirm']) ? ' aria-invalid="true"' : '' ?>>
                <p class="field-error" role="alert"><?= e($errors['password_confirm'] ?? '') ?></p>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Create account</button>
        </form>

        <p class="center-text muted">Already have an account? <a href="<?= e(url('login.php')) ?>">Log in</a></p>
    </div>
</section>
