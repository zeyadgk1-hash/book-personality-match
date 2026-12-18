<?php
require __DIR__ . '/includes/bootstrap.php';

$top   = books_search(['sort' => 'rating'], 1, 6)['items'];
$stats = [
    'books'   => count_rows('books'),
    'readers' => count_rows('users'),
    'reviews' => count_rows('reviews'),
];

$picks = [];
$user  = current_user();
if ($user && prefs_complete((int) $user['id'])) {
    $picks = recommend_for_user((int) $user['id'], 3);
}

render('home', [
    'pageTitle' => '',
    'active'    => 'home',
    'top'       => $top,
    'stats'     => $stats,
    'picks'     => $picks,
]);
