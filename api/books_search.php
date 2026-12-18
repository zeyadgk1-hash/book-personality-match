<?php
/**
 * JSON endpoint used by the "Browse books" page for live search, filtering,
 * sorting and pagination without reloading the page.
 */
require __DIR__ . '/../includes/bootstrap.php';

$filters = books_filters_from_request($_GET);
$page    = (int) req_str($_GET, 'page', 6);
$result  = books_search($filters, $page, BOOKS_PER_PAGE);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

echo json_encode([
    'html'  => render_partial('books/results', [
        'result'  => $result,
        'filters' => $filters,
        'path'    => 'books.php',
    ]),
    'total' => $result['pager']['total'],
    'page'  => $result['pager']['page'],
    'pages' => $result['pager']['pages'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
