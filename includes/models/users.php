<?php
/** Users: create / read / update / delete. */

function user_find(int $id): ?array
{
    return db_one('SELECT id, name, email, role, created_at FROM users WHERE id = ?', [$id]);
}

/** Includes password_hash - only for login / password checks. */
function user_find_by_email(string $email): ?array
{
    return db_one('SELECT * FROM users WHERE email = ?', [strtolower($email)]);
}

function user_with_hash(int $id): ?array
{
    return db_one('SELECT * FROM users WHERE id = ?', [$id]);
}

function user_email_taken(string $email, int $exceptId = 0): bool
{
    return db_value('SELECT 1 FROM users WHERE email = ? AND id <> ?', [strtolower($email), $exceptId]) !== null;
}

function user_create(string $name, string $email, string $password, string $role = 'user'): int
{
    return db_insert(
        'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)',
        [$name, strtolower($email), password_hash($password, PASSWORD_DEFAULT), $role]
    );
}

function user_update_profile(int $id, string $name, string $email): void
{
    db_run('UPDATE users SET name = ?, email = ? WHERE id = ?', [$name, strtolower($email), $id]);
}

function user_update_password(int $id, string $password): void
{
    db_run('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $id]);
}

function user_set_role(int $id, string $role): void
{
    if (in_array($role, ['user', 'admin'], true)) {
        db_run('UPDATE users SET role = ? WHERE id = ?', [$role, $id]);
    }
}

function user_delete(int $id): void
{
    db_run('DELETE FROM users WHERE id = ?', [$id]);
}

function users_count_admins(): int
{
    return (int) db_value("SELECT COUNT(*) FROM users WHERE role = 'admin'");
}

function users_list(string $q = ''): array
{
    $sql = 'SELECT u.id, u.name, u.email, u.role, u.created_at,
                   (SELECT COUNT(*) FROM reviews r WHERE r.user_id = u.id) AS review_count,
                   (SELECT COUNT(*) FROM user_traits ut WHERE ut.user_id = u.id) AS quiz_answers
            FROM users u';
    $params = [];
    if ($q !== '') {
        $sql .= " WHERE u.name LIKE ? ESCAPE '!' OR u.email LIKE ? ESCAPE '!'";
        $like = '%' . like_escape($q) . '%';
        $params = [$like, $like];
    }
    $sql .= ' ORDER BY u.created_at DESC, u.id DESC';
    return db_all($sql, $params);
}

/** Row counts for the admin dashboard (table names are hard-coded). */
function count_rows(string $what): int
{
    $tables = ['users' => 'users', 'books' => 'books', 'reviews' => 'reviews', 'genres' => 'genres', 'tropes' => 'tropes'];
    if (!isset($tables[$what])) {
        return 0;
    }
    return (int) db_value('SELECT COUNT(*) FROM ' . $tables[$what]);
}
