<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('profile.php');
}

$errors = [];
$values = ['name' => '', 'email' => ''];

if (is_post()) {
    csrf_verify();
    $values['name']  = req_str($_POST, 'name', 60);
    $values['email'] = strtolower(req_str($_POST, 'email', 190));
    $password = req_raw($_POST, 'password');
    $confirm  = req_raw($_POST, 'password_confirm');

    if ($err = v_name($values['name'])) {
        $errors['name'] = $err;
    }
    if ($err = v_email($values['email'])) {
        $errors['email'] = $err;
    } elseif (user_email_taken($values['email'])) {
        $errors['email'] = 'An account with this email already exists.';
    }
    if ($err = v_password($password)) {
        $errors['password'] = $err;
    }
    if ($password !== $confirm) {
        $errors['password_confirm'] = 'Passwords do not match.';
    }

    if (!$errors) {
        try {
            $id = user_create($values['name'], $values['email'], $password);
            login_user($id);
            flash('success', 'Welcome, ' . $values['name'] . '! Take the quiz to get your first matches.');
            redirect('quiz.php');
        } catch (PDOException $e) {
            if (!is_duplicate_error($e)) {
                throw $e;
            }
            $errors['email'] = 'An account with this email already exists.';
        }
    }
}

render('auth/register', [
    'pageTitle' => 'Create account',
    'active'    => 'register',
    'errors'    => $errors,
    'values'    => $values,
]);
