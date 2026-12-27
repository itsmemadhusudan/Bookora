<?php
require 'includes/bootstrap.php';
$pageTitle = 'Style Guide';
$pageCss = 'style-guide.css';
require 'includes/header.php';
?>
<div class="container">
    <h1>Bookora Style Guide</h1>
    <p class="muted">Every Book Finds Its Reader.</p>

    <section class="guide-block">
        <h2>Colors</h2>
        <div class="swatch-grid">
            <div class="swatch" style="background:#172B4D;">Navy</div>
            <div class="swatch" style="background:#233B5D;">Secondary navy</div>
            <div class="swatch" style="background:#2D8A62;">Brand green</div>
            <div class="swatch" style="background:#EAF5EF;color:#172B4D;">Light green</div>
            <div class="swatch" style="background:#F8F9F7;color:#172B4D;">Background</div>
            <div class="swatch" style="background:#D99A32;">Warning</div>
            <div class="swatch" style="background:#D94F4F;">Danger</div>
        </div>
    </section>

    <section class="guide-block">
        <h2>Buttons</h2>
        <button class="btn">Primary</button>
        <button class="btn btn-secondary">Secondary</button>
        <button class="btn btn-outline">Outline</button>
    </section>

    <section class="guide-block">
        <h2>Badges</h2>
        <?php status_badge('approved'); ?>
        <?php status_badge('pending'); ?>
        <?php status_badge('rejected'); ?>
        <?php status_badge('shipped'); ?>
        <?php status_badge('delivered'); ?>
    </section>
</div>
<?php require 'includes/footer.php'; ?>
