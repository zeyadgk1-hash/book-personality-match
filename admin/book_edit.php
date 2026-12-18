<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$id   = (int) req_str($_GET, 'id', 10);
$book = null;
if ($id > 0) {
    $book = book_find($id);
    if (!$book) {
        abort(404);
    }
}

$genres = get_genres();
$tropes = get_tropes();
$traits = get_traits();

$form = [
    'title'            => $book['title'] ?? '',
    'author'           => $book['author'] ?? '',
    'description'      => $book['description'] ?? '',
    'publication_year' => $book['publication_year'] ?? '',
    'pages'            => $book['pages'] ?? '',
    'cover_color'      => $book['cover_color'] ?? '#8e3b46',
    'genre_ids'        => $book ? array_map('intval', array_column($book['genres'], 'id')) : [],
    'trope_ids'        => $book ? array_map('intval', array_column($book['tropes'], 'id')) : [],
    'traits'           => $book['traits'] ?? [],
];
$errors = [];

if (is_post()) {
    csrf_verify();

    $form['title']            = req_str($_POST, 'title', 200);
    $form['author']           = req_str($_POST, 'author', 120);
    $form['description']      = req_str($_POST, 'description', 5000);
    $form['publication_year'] = req_str($_POST, 'publication_year', 6);
    $form['pages']            = req_str($_POST, 'pages', 6);
    $form['cover_color']      = req_str($_POST, 'cover_color', 7);

    $form['genre_ids'] = array_values(array_intersect(req_int_list($_POST['genres'] ?? null), array_map('intval', array_column($genres, 'id'))));
    $form['trope_ids'] = array_values(array_intersect(req_int_list($_POST['tropes'] ?? null), array_map('intval', array_column($tropes, 'id'))));

    $rawTraits = (isset($_POST['traits']) && is_array($_POST['traits'])) ? $_POST['traits'] : [];
    $traitVals = [];
    foreach ($traits as $t) {
        $v = $rawTraits[(int) $t['id']] ?? null;
        if (is_scalar($v) && ctype_digit((string) $v) && (int) $v >= 1 && (int) $v <= 5) {
            $traitVals[(int) $t['id']] = (int) $v;
        }
    }
    $form['traits'] = $traitVals;

    if ($form['title'] === '') {
        $errors['title'] = 'Title is required.';
    }
    if ($form['author'] === '') {
        $errors['author'] = 'Author is required.';
    }
    if (str_len($form['description']) < 10) {
        $errors['description'] = 'Description must be at least 10 characters.';
    } elseif (str_len($form['description']) > 2000) {
        $errors['description'] = 'Description must be 2000 characters or fewer.';
    }
    $maxYear = (int) date('Y') + 1;
    if ($form['publication_year'] !== '' && (!ctype_digit($form['publication_year']) || (int) $form['publication_year'] < 1000 || (int) $form['publication_year'] > $maxYear)) {
        $errors['publication_year'] = "Enter a year between 1000 and $maxYear.";
    }
    if ($form['pages'] !== '' && (!ctype_digit($form['pages']) || (int) $form['pages'] < 1 || (int) $form['pages'] > 9999)) {
        $errors['pages'] = 'Pages must be a number between 1 and 9999.';
    }
    if (!valid_hex($form['cover_color'])) {
        $errors['cover_color'] = 'Choose a valid cover color.';
    }
    if (!$form['genre_ids']) {
        $errors['genres'] = 'Pick at least one genre.';
    }
    if (count($traitVals) !== count($traits)) {
        $errors['traits'] = 'Set a value (1-5) for every personality dimension.';
    }

    if (!$errors) {
        $data = [
            'title'            => $form['title'],
            'author'           => $form['author'],
            'description'      => $form['description'],
            'publication_year' => $form['publication_year'] === '' ? null : (int) $form['publication_year'],
            'pages'            => $form['pages'] === '' ? null : (int) $form['pages'],
            'cover_color'      => strtolower($form['cover_color']),
            'genre_ids'        => $form['genre_ids'],
            'trope_ids'        => $form['trope_ids'],
            'traits'           => $traitVals,
        ];
        try {
            book_save($data, $id ?: null);
            flash('success', $book ? 'Book updated.' : 'Book added.');
            redirect('admin/books.php');
        } catch (PDOException $e) {
            if (!is_duplicate_error($e)) {
                throw $e;
            }
            $errors['title'] = 'A book with this title and author already exists.';
        }
    }
}

render('admin/book_form', [
    'pageTitle' => $book ? 'Edit book' : 'Add book',
    'active'    => 'admin',
    'adminTab'  => 'books',
    'book'      => $book,
    'form'      => $form,
    'errors'    => $errors,
    'genres'    => $genres,
    'tropes'    => $tropes,
    'traits'    => $traits,
]);
