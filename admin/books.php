<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    csrf_verify();
    if (req_str($_POST, 'action', 10) === 'delete') {
        $id   = (int) req_str($_POST, 'id', 10);
        $book = $id > 0 ? book_find($id) : null;
        if ($book) {
            book_delete($id);
            flash('success', '"' . $book['title'] . '" was deleted.');
        } else {
            flash('error', 'That book no longer exists.');
        }
    }
    redirect('admin/books.php');
}

$filters = books_filters_from_request($_GET);
$filters['sort'] = 'title';
$page   = (int) req_str($_GET, 'page', 6);
$result = books_search($filters, $page, 15);

render('admin/books', [
    'pageTitle' => 'Manage books',
    'active'    => 'admin',
    'adminTab'  => 'books',
    'filters'   => $filters,
    'result'    => $result,
]);
