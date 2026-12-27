<?php
// Create a CSRF token for forms
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

// Print a hidden CSRF field
function csrf_field()
{
    echo '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

// Stop the request if the CSRF token is missing or wrong
function csrf_check()
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals(csrf_token(), $token)) {
        set_flash('error', 'The form expired. Please try again.');
        redirect(base_path() . 'index.php');
    }
}
