<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Checkout | FruityDay';
$activePage = '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user'])) {
    header('Location: ' . url('login.php'));
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: ' . url('product.php'));
    exit;
}

try {
    $pdo = getPDO();
} catch (Throwable $e) {
    $pdo = null;
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

$message = '';
$error = '';
$orderId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    if (!$pdo) {
        $error = 'Unable to process order.';
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user']['id'], $total]);
            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cart as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['qty'], $item['price']]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            $message = 'Order placed successfully!';
        } catch (Throwable $e) {
            $pdo->rollBack();
            $error = 'Order failed. Please try again.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<main class="section checkout-page">
    <div class="container">
        <?php if ($message): ?>
            <div class="checkout-success">
                <div class="success-icon">
                    <svg viewBox="0 0 24 24" width="80" height="80" fill="none" stroke="#0f6b1d" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12l2.5 2.5L16 9"/>
                    </svg>
                </div>
                <h1 class="title">Order Confirmed!</h1>
                <p class="subtitle">Thank you for your order, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</p>
                <div class="success-details">
                    <p><strong>Order ID:</strong> #<?= $orderId ?></p>
                    <p><strong>Payment Method:</strong> Cash on Delivery</p>
                    <p><strong>Total:</strong> Rp. <?= number_format($total, 0, ',', '.') ?></p>
                </div>
                <p class="success-note">Please prepare the exact amount when our courier arrives. You will receive a confirmation email shortly.</p>
                <div class="success-actions">
                    <a class="btn" href="<?= url('orders.php') ?>">View My Orders</a>
                    <a class="btn secondary" href="<?= url('product.php') ?>">Continue Shopping</a>
                </div>
            </div>
        <?php else: ?>
            <div class="checkout-header text-center">
                <h1 class="title">Checkout</h1>
                <p class="subtitle">Complete your order in just a few steps</p>
            </div>

            <div class="checkout-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <span>Cart</span>
                </div>
                <div class="step-line active"></div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <span>Details</span>
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-number">3</div>
                    <span>Complete</span>
                </div>
            </div>

            <div class="checkout-grid">
                <div class="checkout-form-card">
                    <?php if ($error): ?>
                        <div class="alert error"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <form method="post">
                        <div class="form-section">
                            <h3>
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                Delivery Address
                            </h3>
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input id="name" name="name" type="text" value="<?= htmlspecialchars($_SESSION['user']['name']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="address">Street Address</label>
                                <input id="address" name="address" type="text" placeholder="Jl. Sudirman No. 123" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input id="city" name="city" type="text" placeholder="Jakarta" required>
                                </div>
                                <div class="form-group">
                                    <label for="province">Province</label>
                                    <input id="province" name="province" type="text" placeholder="DKI Jakarta" required>
                                </div>
                                <div class="form-group" style="max-width:120px;">
                                    <label for="zip">ZIP Code</label>
                                    <input id="zip" name="zip" type="text" placeholder="12345" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input id="phone" name="phone" type="tel" placeholder="+62 812 3456 7890" required>
                            </div>
                            <div class="form-group">
                                <label for="notes">Delivery Notes (Optional)</label>
                                <textarea id="notes" name="notes" rows="2" placeholder="e.g. Leave at front door, call when arriving..."></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                                    <line x1="1" y1="10" x2="23" y2="10"/>
                                </svg>
                                Payment Method
                            </h3>
                            <div class="payment-option selected">
                                <div class="payment-radio">
                                    <span class="radio-dot"></span>
                                </div>
                                <div class="payment-icon">
                                    <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="#e66f0a" stroke-width="1.5">
                                        <rect x="2" y="6" width="20" height="12" rx="2"/>
                                        <path d="M12 12a2 2 0 100-4 2 2 0 000 4z"/>
                                        <path d="M6 12h.01M18 12h.01"/>
                                    </svg>
                                </div>
                                <div class="payment-info">
                                    <strong>Cash on Delivery (COD)</strong>
                                    <small>Pay with cash when your order arrives</small>
                                </div>
                                <div class="payment-badge">Recommended</div>
                            </div>
                        </div>

                        <div class="form-section shipping-info">
                            <div class="shipping-badge">
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#0f6b1d" stroke-width="2">
                                    <rect x="1" y="3" width="15" height="13"/>
                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                                    <circle cx="5.5" cy="18.5" r="2.5"/>
                                    <circle cx="18.5" cy="18.5" r="2.5"/>
                                </svg>
                                <span><strong>Free Shipping</strong> — Estimated delivery: 2-3 business days</span>
                            </div>
                        </div>

                        <button class="btn checkout-btn" type="submit" name="confirm">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                            Place Order — Rp. <?= number_format($total, 0, ',', '.') ?>
                        </button>
                    </form>
                </div>


                <div class="checkout-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-items">
                        <?php foreach ($cart as $item): ?>
                            <div class="summary-item">
                                <img src="<?= htmlspecialchars(asset(ltrim($item['image'] ?? 'assets/img/placeholder.svg', '/'))) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                <div class="item-details">
                                    <strong><?= htmlspecialchars($item['name']) ?></strong>
                                    <span>Qty: <?= $item['qty'] ?></span>
                                </div>
                                <div class="item-price">
                                    Rp. <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="summary-totals">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rp. <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span class="free-text">FREE</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>Rp. <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                    </div>
                    <a href="<?= url('cart.php') ?>" class="edit-cart-link">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        Edit Cart
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
