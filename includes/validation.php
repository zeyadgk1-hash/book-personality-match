<?php
/**
 * Server-side validation rules (the JavaScript in assets/js/app.js mirrors
 * these for instant feedback, but the server never trusts the browser).
 * Each function returns an error message, or null when the value is valid.
 */

function v_name(string $name): ?string
{
    $len = str_len($name);
    if ($len < 2) {
        return 'Name must be at least 2 characters.';
    }
    if ($len > 60) {
        return 'Name must be 60 characters or fewer.';
    }
    return null;
}

function v_email(string $email): ?string
{
    if ($email === '') {
        return 'Email is required.';
    }
    if (str_len($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Enter a valid email address.';
    }
    return null;
}

function v_password(string $pw): ?string
{
    if (strlen($pw) < 8) {
        return 'Password must be at least 8 characters.';
    }
    if (strlen($pw) > 72) {
        return 'Password must be 72 characters or fewer.';
    }
    if (!preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw)) {
        return 'Password must contain at least one letter and one number.';
    }
    return null;
}

function v_rating($rating): ?string
{
    if (!is_numeric($rating) || (int) $rating < 1 || (int) $rating > 5) {
        return 'Please choose a rating from 1 to 5 stars.';
    }
    return null;
}

function v_comment(string $comment): ?string
{
    if (str_len($comment) > 1000) {
        return 'Review must be 1000 characters or fewer.';
    }
    return null;
}
