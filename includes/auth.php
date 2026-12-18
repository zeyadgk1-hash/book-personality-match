<?php
/**
 * Authentication & authorization (session based).
 */

/** The logged-in user (fresh from the database) or null. */
function current_user(bool $refresh = false): ?array
{
    static $user = false;
    if ($refresh) {
        $user = false;
    }
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $user = user_find((int) $_SESSION['user_id']);
            if ($user === null) {
                unset($_SESSION['user_id']);
            }
        }
    }
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'admin';
}

function login_user(int $userId): void
{
    session_regenerate_id(true);          // prevents session fixation
    $_SESSION['user_id'] = $userId;
    current_user(true);
}

function logout_user(): void
{
    unset($_SESSION['user_id'], $_SESSION['csrf']);
    session_regenerate_id(true);
    current_user(true);
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('warning', 'Please log in to continue.');
        redirect('login.php?next=' . rawurlencode(current_relative_url()));
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        abort(403);
    }
}
