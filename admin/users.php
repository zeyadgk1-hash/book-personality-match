<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$me = current_user();

if (is_post()) {
    csrf_verify();
    $action = req_str($_POST, 'action', 10);
    $id     = (int) req_str($_POST, 'id', 10);
    $target = $id > 0 ? user_find($id) : null;

    if (!$target) {
        flash('error', 'That user no longer exists.');
    } elseif ((int) $target['id'] === (int) $me['id']) {
        flash('error', 'You cannot change or delete your own account here. Use your profile page.');
    } elseif ($action === 'role') {
        $role = req_str($_POST, 'role', 10) === 'admin' ? 'admin' : 'user';
        if ($role === 'user' && $target['role'] === 'admin' && users_count_admins() <= 1) {
            flash('error', 'At least one administrator is required.');
        } else {
            user_set_role($id, $role);
            flash('success', $target['name'] . ' is now ' . ($role === 'admin' ? 'an administrator' : 'a regular reader') . '.');
        }
    } elseif ($action === 'delete') {
        if ($target['role'] === 'admin' && users_count_admins() <= 1) {
            flash('error', 'At least one administrator is required.');
        } else {
            user_delete($id);
            flash('success', 'User "' . $target['name'] . '" and their data were deleted.');
        }
    }
    redirect('admin/users.php');
}

$q = req_str($_GET, 'q', 100);

render('admin/users', [
    'pageTitle' => 'Manage users',
    'active'    => 'admin',
    'adminTab'  => 'users',
    'q'         => $q,
    'users'     => users_list($q),
    'meId'      => (int) $me['id'],
]);
