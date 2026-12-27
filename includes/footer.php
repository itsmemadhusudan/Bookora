    </main>
    <section class="newsletter-bar">
        <div class="container newsletter-inner">
            <div>
                <strong>Subscribe to Our Newsletter</strong>
                <p>Get updates on new books, deals, author events, and more.</p>
            </div>
            <form action="<?php echo e(base_path()); ?>actions/newsletter-action.php" method="post">
                <?php csrf_field(); ?>
                <input type="email" name="email" placeholder="Enter your email address" required>
                <button class="btn btn-gold" type="submit">Subscribe</button>
            </form>
            <div class="follow-us">
                <span>Follow Us</span>
                <i class="fa-brands fa-facebook-f"></i>
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-x-twitter"></i>
            </div>
        </div>
    </section>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <strong>BOOKORA</strong>
                <p>Find your next chapter. Buy new and used books from trusted sellers.</p>
            </div>
            <div>
                <strong>Shop</strong>
                <a href="<?php echo e(base_path()); ?>bookingpage.php">Browse books</a>
                <a href="<?php echo e(base_path()); ?>category.php?slug=programming">Programming</a>
                <a href="<?php echo e(base_path()); ?>category.php?slug=novels">Novels</a>
                <a href="<?php echo e(base_path()); ?>registration.php">Sell on Bookora</a>
            </div>
            <div>
                <strong>Company</strong>
                <a href="<?php echo e(base_path()); ?>about.php">About Us</a>
                <a href="<?php echo e(base_path()); ?>contact.php">Contact</a>
                <a href="<?php echo e(base_path()); ?>style-guide.php">Style guide</a>
            </div>
            <div>
                <strong>Contact</strong>
                <p>nina.v@example.com</p>
                <p>+977-9800000000</p>
                <p>Kathmandu, Nepal</p>
                <p>Cash on Delivery</p>
            </div>
        </div>
        <div class="container footer-bottom">
            BOOKORA — Every Book Finds Its Reader.
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(base_path()); ?>assets/js/main.js"></script>
    <script src="<?php echo e(base_path()); ?>assets/js/validation.js"></script>
</body>
</html>
