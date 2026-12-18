<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

$user = current_user();
$uid  = (int) $user['id'];

$errors = ['profile' => [], 'password' => [], 'delete' => []];
$values = ['name' => $user['name'], 'email' => $user['email']];

if (is_post()) {
    csrf_verify();
    $action = req_str($_POST, 'action', 20);

    if ($action === 'profile') {
        $values['name']  = req_str($_POST, 'name', 60);
        $values['email'] = strtolower(req_str($_POST, 'email', 190));

        if ($err = v_name($values['name'])) {
            $errors['profile']['name'] = $err;
        }
        if ($err = v_email($values['email'])) {
            $errors['profile']['email'] = $err;
        } elseif (user_email_taken($values['email'], $uid)) {
            $errors['profile']['email'] = 'Another account already uses this email.';
        }
        if (!$errors['profile']) {
            try {
                user_update_profile($uid, $values['name'], $values['email']);
                flash('success', 'Profile updated.');
                redirect('profile.php');
            } catch (PDOException $e) {
                if (!is_duplicate_error($e)) {
                    throw $e;
                }
                $errors['profile']['email'] = 'Another account already uses this email.';
            }
        }
    } elseif ($action === 'password') {
        $current = req_raw($_POST, 'current_password');
        $new     = req_raw($_POST, 'new_password');
        $confirm = req_raw($_POST, 'new_password_confirm');
        $row     = user_with_hash($uid);

        if (!$row || !password_verify($current, $row['password_hash'])) {
            $errors['password']['current_password'] = 'Your current password is incorrect.';
        }
        if ($err = v_password($new)) {
            $errors['password']['new_password'] = $err;
        }
        if ($new !== $confirm) {
            $errors['password']['new_password_confirm'] = 'Passwords do not match.';
        }
        if (!$errors['password']) {
            user_update_password($uid, $new);
            session_regenerate_id(true);
            flash('success', 'Password changed.');
            redirect('profile.php');
        }
    } elseif ($action === 'delete') {
        $password = req_raw($_POST, 'delete_password');
        $row      = user_with_hash($uid);

        if (!$row || !password_verify($password, $row['password_hash'])) {
            $errors['delete']['delete_password'] = 'Password is incorrect.';
        } elseif ($user['role'] === 'admin' && users_count_admins() <= 1) {
            $errors['delete']['delete_password'] = 'You are the only administrator, so this account cannot be deleted.';
        } else {
            user_delete($uid);
            logout_user();
            flash('success', 'Your account and all its data were deleted.');
            redirect('index.php');
        }
    }
}

$traits   = get_traits();
$prefs    = prefs_get($uid);
$hasQuiz  = $prefs['traits'] !== [];
$archetype = $hasQuiz ? reader_archetype(traits_by_code($prefs['traits'], $traits)) : null;

$genreNames = [];
foreach (get_genres() as $g) {
    if (in_array((int) $g['id'], $prefs['genres'], true)) {
        $genreNames[] = $g['name'];
    }
}
$tropeNames = [];
foreach (get_tropes() as $t) {
    if (in_array((int) $t['id'], $prefs['tropes'], true)) {
        $tropeNames[] = $t['name'];
    }
}

render('profile', [
    'pageTitle'  => 'My profile',
    'active'     => 'profile',
    'user'       => $user,
    'values'     => $values,
    'errors'     => $errors,
    'traits'     => $traits,
    'traitVals'  => $prefs['traits'],
    'hasQuiz'    => $hasQuiz,
    'archetype'  => $archetype,
    'genreNames' => $genreNames,
    'tropeNames' => $tropeNames,
    'myReviews'  => reviews_by_user($uid),
]);
