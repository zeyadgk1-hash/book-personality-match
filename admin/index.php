<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

render('admin/dashboard', [
    'pageTitle' => 'Admin dashboard',
    'active'    => 'admin',
    'adminTab'  => 'dashboard',
    'counts'    => [
        'Books'   => count_rows('books'),
        'Readers' => count_rows('users'),
        'Reviews' => count_rows('reviews'),
        'Genres'  => count_rows('genres'),
        'Tropes'  => count_rows('tropes'),
    ],
    'latest'    => reviews_latest(6),
    'topBooks'  => books_search(['sort' => 'rating'], 1, 5)['items'],
]);
