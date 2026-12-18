<?php
require __DIR__ . '/includes/bootstrap.php';

$next = safe_next(req_str($_POST + $_GET, 'next', 200), 'recommendations.php');

if (is_logged_in()) {
    redirect($next);
}

$errors = [];
$email  = '';

if (is_post()) {
    csrf_verify();
    $email    = strtolower(req_str($_POST, 'email', 190));
    $password = req_raw($_POST, 'password');

    if ($email === '' || $password === '') {
        $errors['form'] = 'Enter your email and password.';
    } else {
        $row = user_find_by_email($email);
        if (!$row || !password_verify($password, $row['password_hash'])) {
            // Same message for "unknown email" and "wrong password" on purpose.
            $errors['form'] = 'Incorrect email or password.';
        } else {
            if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
                user_update_password((int) $row['id'], $password);
            }
            login_user((int) $row['id']);
            flash('success', 'Welcome back, ' . $row['name'] . '!');
            redirect($next);
        }
    }
}

render('auth/login', [
    'pageTitle' => 'Log in',
    'active'    => 'login',
    'errors'    => $errors,
    'email'     => $email,
    'next'      => $next,
]);
