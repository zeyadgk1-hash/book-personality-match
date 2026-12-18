<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    csrf_verify();
    if (req_str($_POST, 'action', 10) === 'delete') {
        review_delete((int) req_str($_POST, 'id', 10));
        flash('success', 'Review deleted.');
    }
    redirect('admin/reviews.php');
}

render('admin/reviews', [
    'pageTitle' => 'Moderate reviews',
    'active'    => 'admin',
    'adminTab'  => 'reviews',
    'reviews'   => reviews_latest(100),
]);
