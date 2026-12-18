<?php
/** Genres, tropes and personality traits. */

function get_genres(): array
{
    return db_all('SELECT id, name FROM genres ORDER BY name');
}

function get_tropes(): array
{
    return db_all('SELECT id, name FROM tropes ORDER BY name');
}

function get_traits(): array
{
    return db_all('SELECT id, code, name, question, low_label, high_label FROM traits ORDER BY id');
}

/** Genres and tropes share the same simple structure; this maps the public type to real names. */
function taxonomy_meta(string $type): ?array
{
    $map = [
        'genres' => ['table' => 'genres', 'link' => 'book_genres', 'fk' => 'genre_id', 'max' => 60, 'label' => 'Genre'],
        'tropes' => ['table' => 'tropes', 'link' => 'book_tropes', 'fk' => 'trope_id', 'max' => 80, 'label' => 'Trope'],
    ];
    return $map[$type] ?? null;
}

function taxonomy_list(string $type): array
{
    $m = taxonomy_meta($type);
    if (!$m) {
        return [];
    }
    return db_all(
        "SELECT t.id, t.name,
                (SELECT COUNT(*) FROM {$m['link']} l WHERE l.{$m['fk']} = t.id) AS book_count
         FROM {$m['table']} t ORDER BY t.name"
    );
}

function taxonomy_create(string $type, string $name): int
{
    $m = taxonomy_meta($type);
    return db_insert("INSERT INTO {$m['table']} (name) VALUES (?)", [$name]);
}

function taxonomy_rename(string $type, int $id, string $name): void
{
    $m = taxonomy_meta($type);
    db_run("UPDATE {$m['table']} SET name = ? WHERE id = ?", [$name, $id]);
}

function taxonomy_delete(string $type, int $id): void
{
    $m = taxonomy_meta($type);
    db_run("DELETE FROM {$m['table']} WHERE id = ?", [$id]);
}
