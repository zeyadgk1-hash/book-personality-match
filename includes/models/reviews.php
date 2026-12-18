<?php
/** Reviews & ratings: create / read / update / delete. */

function review_find(int $userId, int $bookId): ?array
{
    return db_one('SELECT * FROM reviews WHERE user_id = ? AND book_id = ?', [$userId, $bookId]);
}

function reviews_for_book(int $bookId): array
{
    return db_all(
        'SELECT r.id, r.user_id, r.rating, r.comment, r.created_at, r.updated_at, u.name AS user_name
         FROM reviews r JOIN users u ON u.id = r.user_id
         WHERE r.book_id = ? ORDER BY r.updated_at DESC, r.id DESC',
        [$bookId]
    );
}

function reviews_by_user(int $userId): array
{
    return db_all(
        'SELECT r.id, r.book_id, r.rating, r.comment, r.updated_at, b.title, b.author, b.cover_color
         FROM reviews r JOIN books b ON b.id = r.book_id
         WHERE r.user_id = ? ORDER BY r.updated_at DESC, r.id DESC',
        [$userId]
    );
}

/** Insert or update the user's review of a book. */
function review_save(int $userId, int $bookId, int $rating, ?string $comment): void
{
    $comment = ($comment === null || $comment === '') ? null : $comment;
    $existing = review_find($userId, $bookId);
    if ($existing) {
        db_run('UPDATE reviews SET rating = ?, comment = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$rating, $comment, $existing['id']]);
    } else {
        db_run('INSERT INTO reviews (user_id, book_id, rating, comment) VALUES (?, ?, ?, ?)',
            [$userId, $bookId, $rating, $comment]);
    }
}

/** Used by the quiz: set a star rating but keep any written comment. */
function review_set_rating(int $userId, int $bookId, int $rating): void
{
    $existing = review_find($userId, $bookId);
    if ($existing) {
        db_run('UPDATE reviews SET rating = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?', [$rating, $existing['id']]);
    } else {
        db_run('INSERT INTO reviews (user_id, book_id, rating) VALUES (?, ?, ?)', [$userId, $bookId, $rating]);
    }
}

function review_delete_own(int $userId, int $bookId): void
{
    db_run('DELETE FROM reviews WHERE user_id = ? AND book_id = ?', [$userId, $bookId]);
}

function review_delete(int $id): void
{
    db_run('DELETE FROM reviews WHERE id = ?', [$id]);
}

/** Latest reviews across the site (admin). */
function reviews_latest(int $limit = 50): array
{
    return db_all(
        'SELECT r.id, r.rating, r.comment, r.updated_at, u.name AS user_name, u.email AS user_email,
                b.id AS book_id, b.title
         FROM reviews r
         JOIN users u ON u.id = r.user_id
         JOIN books b ON b.id = r.book_id
         ORDER BY r.updated_at DESC, r.id DESC LIMIT ' . (int) $limit
    );
}

/** [book_id => rating] */
function user_ratings(int $userId): array
{
    $map = [];
    foreach (db_all('SELECT book_id, rating FROM reviews WHERE user_id = ?', [$userId]) as $r) {
        $map[(int) $r['book_id']] = (int) $r['rating'];
    }
    return $map;
}
