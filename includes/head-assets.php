<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="<?php echo e($base); ?>assets/css/style.css">
<link rel="stylesheet" href="<?php echo e($base); ?>assets/css/responsive.css">
<link rel="stylesheet" href="<?php echo e($base); ?>assets/css/bookstore.css">
<?php if (!empty($loadDashboardCss)): ?>
    <link rel="stylesheet" href="<?php echo e($base); ?>assets/css/dashboard.css">
<?php endif; ?>
<?php if (!empty($loadAuthCss)): ?>
    <link rel="stylesheet" href="<?php echo e($base); ?>assets/css/auth.css">
<?php endif; ?>
<link rel="stylesheet" href="<?php echo e($base); ?>assets/css/<?php echo e($pageCss); ?>">
