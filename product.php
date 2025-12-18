<?php
require_once __DIR__ . '/config/database.php';
$activePage = 'product';
$pageTitle = 'Products | FruityDay';

$search = trim($_GET['search'] ?? '');
$perPage = 8;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $perPage;
$totalProducts = 0;
$totalPages = 1;

try {
    $pdo = getPDO();
    if ($search) {
        // Count total products for pagination (with search)
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name LIKE ? OR description LIKE ?");
        $searchParam = '%' . $search . '%';
        $countStmt->execute([$searchParam, $searchParam]);
        $totalProducts = (int) $countStmt->fetchColumn();

        // Fetch current page products (with search)
        // Note: LIMIT/OFFSET are injected as integers to avoid MySQL issues with bound params.
        $limit = (int) $perPage;
        $off = (int) $offset;
        $sql = "SELECT id, name, price, description, image 
                FROM products 
                WHERE name LIKE ? OR description LIKE ? 
                ORDER BY id ASC 
                LIMIT $limit OFFSET $off";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$searchParam, $searchParam]);
        $products = $stmt->fetchAll();
    } else {
        // Count total products for pagination (no search)
        $totalProducts = (int) $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

        // Fetch current page products (no search)
        $limit = (int) $perPage;
        $off = (int) $offset;
        $sql = "SELECT id, name, price, description, image 
                FROM products 
                ORDER BY id ASC 
                LIMIT $limit OFFSET $off";
        $stmt = $pdo->query($sql);
        $products = $stmt->fetchAll();
    }

    $totalPages = max(1, (int) ceil($totalProducts / $perPage));
} catch (Throwable $e) {
    $products = [];
}

include __DIR__ . '/includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="split" style="margin-bottom:24px;">
            <div>
                <h1 class="title">All Juices</h1>
                <?php if ($search): ?>
                    <p class="subtitle">Search results for "<?= htmlspecialchars($search) ?>"</p>
                <?php else: ?>
                    <p class="subtitle">Card-based grid with bold BUY buttons and hover animation.</p>
                <?php endif; ?>
            </div>
            <div class="pill">Cold-pressed • 100% natural • No added sugar</div>
        </div>

        <div class="product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <a href="<?= url('product_detail.php?id=' . $product['id']) ?>">
                            <img src="<?= htmlspecialchars(asset(ltrim($product['image'] ?? 'assets/img/placeholder.svg', '/'))) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </a>
                        <div class="content">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p class="subtitle" style="margin-bottom:8px;"><?= htmlspecialchars(substr($product['description'], 0, 60)) ?>...</p>
                            <div class="price">Rp. <?= number_format($product['price'], 0, ',', '.') ?></div>
                            <form action="<?= url('cart.php') ?>" method="post">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <div class="qty-input">
                                    <button type="button" data-qty-btn="dec" data-target="qty-<?= $product['id'] ?>">-</button>
                                    <input id="qty-<?= $product['id'] ?>" type="number" name="qty" value="1" min="1">
                                    <button type="button" data-qty-btn="inc" data-target="qty-<?= $product['id'] ?>">+</button>
                                </div>
                                <button class="btn" type="submit" name="add_to_cart">Buy</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <?php if ($search): ?>
                    <p class="subtitle">No products found for "<?= htmlspecialchars($search) ?>". <a href="<?= url('product.php') ?>">View all products</a></p>
                <?php else: ?>
                    <p class="subtitle">No products yet. Add some in the admin dashboard.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($products) && $totalPages > 1): ?>
            <?php
            // Preserve search term in pagination links
            $buildPageUrl = function (int $targetPage) use ($search) {
                $params = ['page' => $targetPage];
                if ($search !== '') {
                    $params['search'] = $search;
                }
                return url('product.php') . '?' . http_build_query($params);
            };
            ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="<?= htmlspecialchars($buildPageUrl($page - 1)) ?>" class="page-arrow">&larr;</a>
                <?php else: ?>
                    <span class="page-arrow disabled">&larr;</span>
                <?php endif; ?>

                <span class="page-info">
                    Page <?= $page ?> of <?= $totalPages ?>
                </span>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= htmlspecialchars($buildPageUrl($page + 1)) ?>" class="page-arrow">&rarr;</a>
                <?php else: ?>
                    <span class="page-arrow disabled">&rarr;</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
