<?php
/** A reader's quiz answers: favourite genres, tropes and personality trait scores. */

function prefs_get(int $userId): array
{
    $prefs = ['genres' => [], 'tropes' => [], 'traits' => []];

    foreach (db_all('SELECT genre_id FROM user_genres WHERE user_id = ?', [$userId]) as $r) {
        $prefs['genres'][] = (int) $r['genre_id'];
    }
    foreach (db_all('SELECT trope_id FROM user_tropes WHERE user_id = ?', [$userId]) as $r) {
        $prefs['tropes'][] = (int) $r['trope_id'];
    }
    foreach (db_all('SELECT trait_id, value FROM user_traits WHERE user_id = ?', [$userId]) as $r) {
        $prefs['traits'][(int) $r['trait_id']] = (int) $r['value'];
    }
    return $prefs;
}

function prefs_complete(int $userId): bool
{
    return db_value('SELECT 1 FROM user_traits WHERE user_id = ?', [$userId]) !== null;
}

/** Replace the user's quiz answers. $ratings is [book_id => 1..5] (only rated books). */
function prefs_save(int $userId, array $genreIds, array $tropeIds, array $traits, array $ratings): void
{
    db_transaction(function () use ($userId, $genreIds, $tropeIds, $traits, $ratings) {
        db_run('DELETE FROM user_genres WHERE user_id = ?', [$userId]);
        foreach ($genreIds as $id) {
            db_run('INSERT INTO user_genres (user_id, genre_id) VALUES (?, ?)', [$userId, $id]);
        }
        db_run('DELETE FROM user_tropes WHERE user_id = ?', [$userId]);
        foreach ($tropeIds as $id) {
            db_run('INSERT INTO user_tropes (user_id, trope_id) VALUES (?, ?)', [$userId, $id]);
        }
        db_run('DELETE FROM user_traits WHERE user_id = ?', [$userId]);
        foreach ($traits as $traitId => $value) {
            db_run('INSERT INTO user_traits (user_id, trait_id, value) VALUES (?, ?, ?)', [$userId, $traitId, $value]);
        }
        foreach ($ratings as $bookId => $rating) {
            review_set_rating($userId, (int) $bookId, (int) $rating);
        }
    });
}
