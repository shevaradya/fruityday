<?php
require_once __DIR__ . '/config/database.php';
$activePage = 'product';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/app.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = null;

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
} catch (Throwable $e) {
    $product = null;
}

if (!$product) {
    http_response_code(404);
    echo "Product not found.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $qty = max(1, (int) ($_POST['qty'] ?? 1));
    $existing = $_SESSION['cart'][$id]['qty'] ?? 0;
    $_SESSION['cart'][$id] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'qty' => $existing + $qty,
    ];
    header('Location: ' . url('cart.php'));
    exit;
}

// build gallery images: 1 featured + up to 3 side images
$images = [];
$images[] = $product['image'] ?? 'assets/img/placeholder.svg';
if (!empty($product['image_2'])) $images[] = $product['image_2'];
if (!empty($product['image_3'])) $images[] = $product['image_3'];
if (!empty($product['image_4'])) $images[] = $product['image_4'];
// ensure at least one
if (!$images[0]) {
    $images[0] = 'assets/img/placeholder.svg';
}

$pageTitle = $product['name'] . " | FruityDay";

include __DIR__ . '/includes/header.php';
?>

<main class="section product-detail-page">
    <div class="container">
        <a href="<?= url('product.php') ?>" class="back-link">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            Back to Products
        </a>

        <div class="product-detail-grid">
            <div class="product-gallery">
                <div class="main-image-wrapper">
                    <img id="mainProductImage" src="<?= htmlspecialchars(asset(ltrim($images[0], '/'))) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                </div>
                <?php if (count($images) > 1): ?>
                <div class="thumb-list">
                    <?php foreach ($images as $idx => $img): ?>
                        <button type="button" class="thumb-btn <?= $idx === 0 ? 'active' : '' ?>" onclick="changeMainImage(this, '<?= htmlspecialchars(asset(ltrim($img, '/'))) ?>')">
                            <img src="<?= htmlspecialchars(asset(ltrim($img, '/'))) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="product-info-card">
                <div class="product-badge">Fresh Juice</div>
                <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>
                <div class="product-price">Rp. <?= number_format($product['price'], 0, ',', '.') ?></div>
                
                <div class="product-description">
                    <h4>Description</h4>
                    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                </div>

                <div class="product-features">
                    <div class="feature">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#0f6b1d" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>100% Natural</span>
                    </div>
                    <div class="feature">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#0f6b1d" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>Cold-Pressed</span>
                    </div>
                    <div class="feature">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#0f6b1d" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>No Added Sugar</span>
                    </div>
                </div>

                <form method="post" action="<?= url('product_detail.php?id=' . $id) ?>" class="product-form">
                    <div class="quantity-section">
                        <label>Quantity</label>
                        <div class="qty-control">
                            <button type="button" class="qty-btn" data-qty-btn="dec" data-target="qty-detail">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                </svg>
                            </button>
                            <input id="qty-detail" type="number" name="qty" value="1" min="1">
                            <button type="button" class="qty-btn" data-qty-btn="inc" data-target="qty-detail">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="12" y1="5" x2="12" y2="19"/>
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <button class="btn add-cart-btn" type="submit" name="add_to_cart">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 001.98 1.61h9.72a2 2 0 001.98-1.61L23 6H6"/>
                        </svg>
                        Add to Cart
                    </button>
                </form>

                <div class="shipping-note">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#0f6b1d" stroke-width="2">
                        <rect x="1" y="3" width="15" height="13"/>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                        <circle cx="5.5" cy="18.5" r="2.5"/>
                        <circle cx="18.5" cy="18.5" r="2.5"/>
                    </svg>
                    <span>Free shipping on all orders</span>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function changeMainImage(btn, src) {
    const mainImg = document.getElementById('mainProductImage');
    mainImg.style.opacity = '0';
    setTimeout(() => {
        mainImg.src = src;
        mainImg.style.opacity = '1';
    }, 150);
    document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
