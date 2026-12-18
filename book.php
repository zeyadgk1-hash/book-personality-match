<?php
require __DIR__ . '/includes/bootstrap.php';

$id   = (int) req_str($_GET, 'id', 10);
$book = $id > 0 ? book_find($id) : null;
if (!$book) {
    abort(404);
}

$user   = current_user();
$errors = [];
$form   = ['rating' => 0, 'comment' => ''];
$mine   = null;

if ($user) {
    $mine = review_find((int) $user['id'], $id);
    if ($mine) {
        $form = ['rating' => (int) $mine['rating'], 'comment' => (string) $mine['comment']];
    }
}

if (is_post()) {
    require_login();
    csrf_verify();
    $uid    = (int) $user['id'];
    $action = req_str($_POST, 'action', 10);

    if ($action === 'delete') {
        review_delete_own($uid, $id);
        flash('success', 'Your review was deleted.');
        redirect('book.php?id=' . $id . '#reviews');
    }

    if ($action === 'save') {
        $ratingRaw = req_str($_POST, 'rating', 2);
        $comment   = req_str($_POST, 'comment', 5000);
        $form      = ['rating' => (int) $ratingRaw, 'comment' => $comment];

        if ($err = v_rating($ratingRaw)) {
            $errors['rating'] = $err;
        }
        if ($err = v_comment($comment)) {
            $errors['comment'] = $err;
        }
        if (!$errors) {
            review_save($uid, $id, (int) $ratingRaw, $comment);
            flash('success', $mine ? 'Your review was updated.' : 'Thanks! Your review was posted.');
            redirect('book.php?id=' . $id . '#reviews');
        }
    }
}

$traits  = get_traits();
$reviews = reviews_for_book($id);
$related = books_related($book, 4);

$match      = null;
$userTraits = [];
if ($user && prefs_complete((int) $user['id'])) {
    $match      = match_for_book((int) $user['id'], $id);
    $userTraits = prefs_get((int) $user['id'])['traits'];
}

render('books/show', [
    'pageTitle'  => $book['title'],
    'active'     => 'books',
    'book'       => $book,
    'traits'     => $traits,
    'reviews'    => $reviews,
    'related'    => $related,
    'match'      => $match,
    'userTraits' => $userTraits,
    'form'       => $form,
    'errors'     => $errors,
    'hasMine'    => $mine !== null,
]);
