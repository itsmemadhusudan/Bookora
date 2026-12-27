<?php
require_once __DIR__ . '/bootstrap.php';
$base = base_path();
$pageTitle = $pageTitle ?? 'Dashboard';
$pageCss = $pageCss ?? 'buyer/dashboard.css';
$role = $_SESSION['role'] ?? '';
$loadDashboardCss = true;
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | Bookora</title>
    <?php require __DIR__ . '/head-assets.php'; ?>
</head>
<body class="dashboard-body">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <div class="dashboard-content">
        <header class="dashboard-top">
            <div>
                <button class="btn btn-outline dashboard-toggle" type="button" data-sidebar-toggle>
                    <i class="fa-solid fa-bars"></i> Menu
                </button>
                <h1><?php echo e($pageTitle); ?></h1>
            </div>
            <span><?php echo e($_SESSION['name'] ?? ''); ?></span>
        </header>
        <?php require __DIR__ . '/flash-message.php'; ?>
