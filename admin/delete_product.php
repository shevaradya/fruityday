<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? 'user') !== 'admin') {
    header('Location: ' . url('login.php'));
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
} catch (Throwable $e) {
    // ignore for now
}

header('Location: ' . url('admin/dashboard.php'));
exit;

