<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Order History | FruityDay';
$activePage = '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user'])) {
    header('Location: ' . url('login.php'));
    exit;
}

$user = $_SESSION['user'];
$orders = [];
$itemsByOrder = [];

try {
    $pdo = getPDO();

    // Fetch orders
    $ordersStmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $ordersStmt->execute([$user['id']]);
    $orders = $ordersStmt->fetchAll();

    // Fetch order items with product info
    if ($orders) {
        $orderIds = array_column($orders, 'id');
        $in = implode(',', array_fill(0, count($orderIds), '?'));
        $itemsStmt = $pdo->prepare("
            SELECT oi.*, p.name, p.image 
            FROM order_items oi 
            JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id IN ($in)
        ");
        $itemsStmt->execute($orderIds);
        foreach ($itemsStmt as $row) {
            $itemsByOrder[$row['order_id']][] = $row;
        }
    }
} catch (Throwable $e) {
    $orders = [];
}

include __DIR__ . '/includes/header.php';
?>

<main class="section orders-page">
    <div class="container">
        <div class="orders-header">
            <a href="<?= url('profile.php') ?>" class="back-link">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                Back to Profile
            </a>
            <h1 class="title">Order History</h1>
            <p class="subtitle">View all your past orders and their details</p>
        </div>

        <?php if ($orders): ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-id">
                                <span class="label">Order ID</span>
                                <strong>#<?= $order['id'] ?></strong>
                            </div>
                            <div class="order-date">
                                <span class="label">Date</span>
                                <strong><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></strong>
                            </div>
                            <div class="order-total">
                                <span class="label">Total</span>
                                <strong>Rp. <?= number_format($order['total'], 0, ',', '.') ?></strong>
                            </div>
                            <div class="order-status">
                                <span class="status-badge completed">Completed</span>
                            </div>
                        </div>
                        <div class="order-items">
                            <?php foreach ($itemsByOrder[$order['id']] ?? [] as $item): ?>
                                <div class="order-item">
                                    <img src="<?= htmlspecialchars(asset(ltrim($item['image'] ?? 'assets/img/placeholder.svg', '/'))) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                    <div class="item-info">
                                        <strong><?= htmlspecialchars($item['name']) ?></strong>
                                        <span>Qty: <?= $item['quantity'] ?></span>
                                    </div>
                                    <div class="item-price">
                                        Rp. <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="order-footer">
                            <span class="payment-method">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                                    <line x1="1" y1="10" x2="23" y2="10"/>
                                </svg>
                                Cash on Delivery
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-orders">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="#ccc" stroke-width="1.5">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                </div>
                <h2>No Orders Yet</h2>
                <p>You haven't placed any orders yet. Start shopping to see your order history here!</p>
                <a href="<?= url('product.php') ?>" class="btn">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

