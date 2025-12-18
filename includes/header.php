<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/app.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'FruityDay' ?></title>
    <meta name="description" content="<?= $pageDescription ?? 'FruityDay - Fresh cold-pressed fruit juices' ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/globals.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    <script src="<?= asset('assets/js/carousel.js') ?>" defer></script>
    <script src="<?= asset('assets/js/cart.js') ?>" defer></script>
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>

