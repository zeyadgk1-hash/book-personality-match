<?php
require __DIR__ . '/includes/bootstrap.php';

// Logging out is a POST with a CSRF token so other sites cannot log users out.
if (is_post()) {
    csrf_verify();
    logout_user();
    flash('success', 'You have been logged out.');
}
redirect('index.php');
