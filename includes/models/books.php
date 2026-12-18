<?php
/** Books: search, read, create, update, delete. */

/** Base SELECT with rating aggregates (sub-queries keep it portable and GROUP BY free). */
function book_select_sql(): string
{
    return 'SELECT b.*,
            (SELECT AVG(r.rating) FROM reviews r WHERE r.book_id = b.id) AS avg_rating,
            (SELECT COUNT(*) FROM reviews r WHERE r.book_id = b.id) AS review_count,
            ((SELECT COALESCE(SUM(r.rating), 0) FROM reviews r WHERE r.book_id = b.id) + 10.5)
              / ((SELECT COUNT(*) FROM reviews r WHERE r.book_id = b.id) + 3) AS bayes_rating
            FROM books b';
}

function book_sort_options(): array
{
    return [
        'title'   => 'Title (A–Z)',
        'rating'  => 'Top rated',
        'popular' => 'Most reviewed',
        'newest'  => 'Newest first',
        'oldest'  => 'Oldest first',
    ];
}

/** Clean filter values coming from $_GET. */
function books_filters_from_request(array $src): array
{
    $sort = req_str($src, 'sort', 20);
    return [
        'q'     => req_str($src, 'q', 100),
        'genre' => ctype_digit(req_str($src, 'genre', 10)) ? (int) $src['genre'] : 0,
        'trope' => ctype_digit(req_str($src, 'trope', 10)) ? (int) $src['trope'] : 0,
        'sort'  => isset(book_sort_options()[$sort]) ? $sort : 'title',
    ];
}

/** Returns ['items' => [...], 'pager' => [...]] */
function books_search(array $filters, int $page = 1, int $perPage = 12): array
{
    $where  = [];
    $params = [];

    $q = $filters['q'] ?? '';
    if ($q !== '') {
        $where[] = "(b.title LIKE ? ESCAPE '!' OR b.author LIKE ? ESCAPE '!')";
        $like = '%' . like_escape($q) . '%';
        $params[] = $like;
        $params[] = $like;
    }
    if (!empty($filters['genre'])) {
        $where[]  = 'EXISTS (SELECT 1 FROM book_genres bg WHERE bg.book_id = b.id AND bg.genre_id = ?)';
        $params[] = (int) $filters['genre'];
    }
    if (!empty($filters['trope'])) {
        $where[]  = 'EXISTS (SELECT 1 FROM book_tropes bt WHERE bt.book_id = b.id AND bt.trope_id = ?)';
        $params[] = (int) $filters['trope'];
    }
    $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

    $orders = [
        'title'   => 'b.title ASC',
        'rating'  => 'bayes_rating DESC, b.title ASC',
        'popular' => 'review_count DESC, b.title ASC',
        'newest'  => 'b.publication_year DESC, b.title ASC',
        'oldest'  => 'b.publication_year ASC, b.title ASC',
    ];
    $order = $orders[$filters['sort'] ?? 'title'] ?? $orders['title'];

    $total = (int) db_value('SELECT COUNT(*) FROM books b' . $whereSql, $params);
    $pager = paginate($total, $page, $perPage);

    $sql = book_select_sql() . $whereSql . ' ORDER BY ' . $order
         . ' LIMIT ' . (int) $pager['per'] . ' OFFSET ' . (int) $pager['offset'];
    $items = attach_taxonomy(db_all($sql, $params));

    return ['items' => $items, 'pager' => $pager];
}

/** Adds ['genres' => [...], 'tropes' => [...]] to each book (2 queries total). */
function attach_taxonomy(array $books): array
{
    if (!$books) {
        return $books;
    }
    $ids = array_map('intval', array_column($books, 'id'));
    $ph  = placeholders(count($ids));

    $gMap = [];
    $rows = db_all("SELECT bg.book_id, g.id, g.name FROM book_genres bg
                    JOIN genres g ON g.id = bg.genre_id
                    WHERE bg.book_id IN ($ph) ORDER BY g.name", $ids);
    foreach ($rows as $r) {
        $gMap[$r['book_id']][] = ['id' => (int) $r['id'], 'name' => $r['name']];
    }

    $tMap = [];
    $rows = db_all("SELECT bt.book_id, t.id, t.name FROM book_tropes bt
                    JOIN tropes t ON t.id = bt.trope_id
                    WHERE bt.book_id IN ($ph) ORDER BY t.name", $ids);
    foreach ($rows as $r) {
        $tMap[$r['book_id']][] = ['id' => (int) $r['id'], 'name' => $r['name']];
    }

    foreach ($books as $i => $b) {
        $books[$i]['genres'] = $gMap[$b['id']] ?? [];
        $books[$i]['tropes'] = $tMap[$b['id']] ?? [];
    }
    return $books;
}

/** One book with genres, tropes and its trait values ([trait_id => value]). */
function book_find(int $id): ?array
{
    $row = db_one(book_select_sql() . ' WHERE b.id = ?', [$id]);
    if (!$row) {
        return null;
    }
    $row = attach_taxonomy([$row])[0];
    $row['traits'] = [];
    foreach (db_all('SELECT trait_id, value FROM book_traits WHERE book_id = ?', [$id]) as $t) {
        $row['traits'][(int) $t['trait_id']] = (int) $t['value'];
    }
    return $row;
}

/** [book_id => [trait_id => value]] for the whole catalogue. */
function all_book_traits(): array
{
    $map = [];
    foreach (db_all('SELECT book_id, trait_id, value FROM book_traits') as $r) {
        $map[(int) $r['book_id']][(int) $r['trait_id']] = (int) $r['value'];
    }
    return $map;
}

/** Books that share at least one genre with $book, best rated first. */
function books_related(array $book, int $limit = 4): array
{
    $genreIds = array_map(function ($g) { return (int) $g['id']; }, $book['genres'] ?? []);
    if (!$genreIds) {
        return [];
    }
    $ph  = placeholders(count($genreIds));
    $sql = book_select_sql() . " WHERE b.id <> ? AND EXISTS (
              SELECT 1 FROM book_genres bg WHERE bg.book_id = b.id AND bg.genre_id IN ($ph))
            ORDER BY bayes_rating DESC, b.title ASC LIMIT " . (int) $limit;
    return attach_taxonomy(db_all($sql, array_merge([(int) $book['id']], $genreIds)));
}

/** Popular books used on the quiz "rate what you've read" step. */
function books_for_quiz(int $limit = 12): array
{
    $sql = book_select_sql() . ' ORDER BY review_count DESC, b.id ASC LIMIT ' . (int) $limit;
    return attach_taxonomy(db_all($sql));
}

/**
 * Create or update a book together with its genres, tropes and trait values.
 * $data keys: title, author, description, publication_year, pages, cover_color,
 *             genre_ids[], trope_ids[], traits[trait_id => 1..5]
 */
function book_save(array $data, ?int $id = null): int
{
    return db_transaction(function () use ($data, $id) {
        $fields = [
            $data['title'], $data['author'], $data['description'],
            $data['publication_year'], $data['pages'], $data['cover_color'],
        ];
        if ($id) {
            db_run('UPDATE books SET title = ?, author = ?, description = ?, publication_year = ?, pages = ?, cover_color = ? WHERE id = ?',
                array_merge($fields, [$id]));
            $bookId = $id;
        } else {
            $bookId = db_insert('INSERT INTO books (title, author, description, publication_year, pages, cover_color) VALUES (?, ?, ?, ?, ?, ?)', $fields);
        }

        db_run('DELETE FROM book_genres WHERE book_id = ?', [$bookId]);
        foreach ($data['genre_ids'] as $gid) {
            db_run('INSERT INTO book_genres (book_id, genre_id) VALUES (?, ?)', [$bookId, $gid]);
        }
        db_run('DELETE FROM book_tropes WHERE book_id = ?', [$bookId]);
        foreach ($data['trope_ids'] as $tid) {
            db_run('INSERT INTO book_tropes (book_id, trope_id) VALUES (?, ?)', [$bookId, $tid]);
        }
        db_run('DELETE FROM book_traits WHERE book_id = ?', [$bookId]);
        foreach ($data['traits'] as $traitId => $value) {
            db_run('INSERT INTO book_traits (book_id, trait_id, value) VALUES (?, ?, ?)', [$bookId, $traitId, $value]);
        }
        return $bookId;
    });
}

function book_delete(int $id): void
{
    db_run('DELETE FROM books WHERE id = ?', [$id]);
}
