<?php
require 'includes/bootstrap.php';
$pageTitle = 'Page not found';
$pageCss = '404.css';
require 'includes/header.php';
?>
<div class="container not-found">
    <h1>Page not found</h1>
    <p>The page you opened is not available.</p>
    <a class="btn" href="index.php">Go to homepage</a>
</div>
<?php require 'includes/footer.php'; ?>
