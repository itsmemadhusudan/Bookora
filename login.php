<?php
require 'includes/bootstrap.php';

$pageTitle = 'Login';
$pageCss = 'login.css';
$loadAuthCss = true;
require 'includes/header.php';
?>
<div class="container auth-page">
    <form class="auth-card" action="actions/login-action.php" method="post">
        <?php csrf_field(); ?>
        <a class="logo" href="index.php"><i class="fa-solid fa-book-open"></i> Bookora</a>
        <h1>Welcome back</h1>
        <p class="auth-lead">Login to manage your cart, orders, or shop.</p>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <div class="password-wrap">
                <input id="loginPassword" type="password" name="password" required>
                <button class="password-toggle" type="button" data-password-toggle="loginPassword" aria-label="Show password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>
        <div class="auth-extra">
            <label><input type="checkbox" name="remember" value="1"> Remember me</label>
            <a href="forgot-password.php">Forgot password</a>
        </div>
        <button class="btn" type="submit" style="width:100%;">Login</button>
        <p class="auth-lead">New here? <a href="registration.php">Create an account</a></p>
    </form>
</div>
<?php require 'includes/footer.php'; ?>
