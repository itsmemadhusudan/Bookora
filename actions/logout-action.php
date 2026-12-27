<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

// Clear the login session
$_SESSION = [];
session_destroy();
redirect(base_path() . 'index.php');
