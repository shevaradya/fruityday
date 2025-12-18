<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
$pageTitle = 'Admin Dashboard | FruityDay';
$activePage = 'admin';
$adminPage = 'dashboard';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? 'user') !== 'admin') {
    header('Location: ' . url('login.php'));
    exit;
}

try {
    $pdo = getPDO();
    $productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $products = $pdo->query("SELECT id, name, price FROM products ORDER BY created_at DESC")->fetchAll();
} catch (Throwable $e) {
    $productCount = $orderCount = 0;
    $products = [];
}

include __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container admin-layout">
        <aside class="admin-sidebar">
            <strong>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></strong>
            <a class="<?= $adminPage === 'dashboard' ? 'active' : '' ?>" href="<?= url('admin/dashboard.php') ?>">Dashboard</a>
            <a class="<?= $adminPage === 'add' ? 'active' : '' ?>" href="<?= url('admin/add_product.php') ?>">Add Product</a>
            <a href="<?= url('logout.php') ?>">Logout</a>
        </aside>

        <section class="admin-content">
            <h1 class="title">Dashboard</h1>
            <div class="grid cols-3" style="margin-bottom:24px;">
                <div class="card card-cta">
                    <span class="tagline">Products</span>
                    <h3 style="font-size:32px;"><?= $productCount ?></h3>
                </div>
                <div class="card card-cta">
                    <span class="tagline">Orders</span>
                    <h3 style="font-size:32px;"><?= $orderCount ?></h3>
                </div>
            </div>

            <h3 class="title" style="font-size:24px;">All Products</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td>Rp. <?= number_format($product['price'], 0, ',', '.') ?></td>
                            <td>
                                <a class="pill" href="<?= url('admin/edit_product.php?id=' . $product['id']) ?>">Edit</a>
                                <a class="pill" href="<?= url('admin/delete_product.php?id=' . $product['id']) ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

