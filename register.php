<?php
require 'includes/bootstrap.php';

$pageTitle = 'Register';
$pageCss = 'register.css';
$loadAuthCss = true;
require 'includes/header.php';
?>
<div class="container auth-page">
    <form class="auth-card register-card" action="actions/registration-action.php" method="post" data-check-passwords>
        <?php csrf_field(); ?>
        <a class="logo" href="index.php"><i class="fa-solid fa-book-open"></i> Bookora</a>
        <h1>Create an account</h1>
        <p class="auth-lead">Join Bookora as a buyer or seller.</p>
        <div class="form-group">
            <label>Full name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mobile number</label>
            <input type="text" name="mobile" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <div class="password-wrap">
                <input id="registerPassword" type="password" name="password" required>
                <button class="password-toggle" type="button" data-password-toggle="registerPassword" aria-label="Show password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>
        <div class="form-group">
            <label>Confirm password</label>
            <div class="password-wrap">
                <input id="registerConfirm" type="password" name="confirm_password" required>
                <button class="password-toggle" type="button" data-password-toggle="registerConfirm" aria-label="Show password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>
        <div class="form-group">
            <label>Account type</label>
            <select name="role" id="roleSelect">
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
            </select>
        </div>
        <div class="seller-fields" id="sellerFields">
            <div class="form-group">
                <label>Shop name</label>
                <input type="text" name="shop_name">
            </div>
            <div class="form-group">
                <label>Shop address</label>
                <textarea name="shop_address"></textarea>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city">
            </div>
            <div class="form-group">
                <label>Province</label>
                <input type="text" name="province">
            </div>
            <div class="form-group">
                <label>Shop description</label>
                <textarea name="shop_description"></textarea>
            </div>
        </div>
        <button class="btn" type="submit" style="width:100%;">Create account</button>
        <p class="auth-lead">Already registered? <a href="loginpage.php">Login</a></p>
    </form>
</div>
<?php require 'includes/footer.php'; ?>
