<?php
require __DIR__ . '/includes/bootstrap.php';

$filters = books_filters_from_request($_GET);
$page    = (int) req_str($_GET, 'page', 6);
$result  = books_search($filters, $page, BOOKS_PER_PAGE);

render('books/index', [
    'pageTitle' => 'Browse books',
    'active'    => 'books',
    'filters'   => $filters,
    'genres'    => get_genres(),
    'tropes'    => get_tropes(),
    'result'    => $result,
]);
