<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Cart | FruityDay';
$activePage = '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = getPDO();
} catch (Throwable $e) {
    $pdo = null;
}

// Add from product list/detail
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $productId = (int) ($_POST['product_id'] ?? 0);
    $qty = max(1, (int) ($_POST['qty'] ?? 1));
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        if ($product = $stmt->fetch()) {
            $existing = $_SESSION['cart'][$productId]['qty'] ?? 0;
            $_SESSION['cart'][$productId] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'qty' => $existing + $qty,
            ];
        }
    }
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $productId => $qty) {
        $qty = max(1, (int) $qty);
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['qty'] = $qty;
        }
    }
}

// Remove
if (isset($_GET['remove'])) {
    $removeId = (int) $_GET['remove'];
    unset($_SESSION['cart'][$removeId]);
    header('Location: ' . url('cart.php'));
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

include __DIR__ . '/includes/header.php';
?>

<main class="section">
    <div class="container">
        <h1 class="title">Your Cart</h1>
        <?php if ($cart): ?>
            <form method="post">
                <div class="grid" style="gap:16px; margin-bottom:24px;">
                    <?php foreach ($cart as $item): ?>
                        <div class="cart-item">
                            <img src="<?= htmlspecialchars(asset(ltrim($item['image'] ?? 'assets/img/placeholder.svg', '/'))) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                            <div>
                                <h3><?= htmlspecialchars($item['name']) ?></h3>
                                <div class="price">Rp. <?= number_format($item['price'], 0, ',', '.') ?></div>
                                <div class="qty-input" style="margin-top:8px;">
                                    <button type="button" data-qty-btn="dec" data-target="qty-cart-<?= $item['id'] ?>">-</button>
                                    <input id="qty-cart-<?= $item['id'] ?>" type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>" min="1">
                                    <button type="button" data-qty-btn="inc" data-target="qty-cart-<?= $item['id'] ?>">+</button>
                                </div>
                            </div>
                            <a class="btn secondary" href="<?= url('cart.php?remove=' . $item['id']) ?>">Remove</a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="btn" type="submit" name="update_cart">Update Cart</button>
            </form>

            <div class="cart-summary">
                <div class="row">
                    <span>Subtotal</span>
                    <span>Rp. <?= number_format($total, 0, ',', '.') ?></span>
                </div>
                <div class="row">
                    <span>Shipping</span>
                    <span>FREE</span>
                </div>
                <hr style="margin:12px 0;">
                <div class="row">
                    <strong>Total</strong>
                    <strong>Rp. <?= number_format($total, 0, ',', '.') ?></strong>
                </div>
                <a class="btn" href="<?= url('checkout.php') ?>" style="width:100%; margin-top:12px;">Checkout</a>
            </div>
        <?php else: ?>
            <p class="subtitle">Your cart is empty. Explore our products.</p>
            <a class="btn" href="<?= url('product.php') ?>">Browse products</a>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

