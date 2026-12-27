<?php
require 'includes/bootstrap.php';
$pageTitle = 'Forgot password';
$pageCss = 'login.css';
$loadAuthCss = true;
require 'includes/header.php';
?>
<div class="container auth-page">
    <div class="auth-card">
        <a class="logo" href="index.php"><i class="fa-solid fa-book-open"></i> Bookora</a>
        <h1>Forgot password</h1>
        <p class="auth-lead">Password reset by email is not enabled on this local site. Contact Bookora support and we will help you recover access.</p>
        <p>Email: nina.v@example.com</p>
        <p>Phone: +977-9800000000</p>
        <a class="btn" href="loginpage.php">Back to login</a>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
