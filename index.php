<?php
require_once __DIR__ . '/config/database.php';
$activePage = 'home';
$pageTitle = 'FruityDay | Fresh Fruit Juices';
$pageDescription = 'Start your day with cold-pressed, vitamin-rich fruit juices.';

$pdo = null;
$topProducts = [];

try {
    $pdo = getPDO();

    // Top 3 products with most buyers (by total quantity sold)
    $sqlTop = "
        SELECT p.id, p.name, p.price, p.image, COALESCE(SUM(oi.quantity), 0) AS total_sold
        FROM products p
        LEFT JOIN order_items oi ON oi.product_id = p.id
        GROUP BY p.id, p.name, p.price, p.image
        ORDER BY total_sold DESC, p.created_at DESC
        LIMIT 3
    ";
    $topProducts = $pdo->query($sqlTop)->fetchAll();
} catch (Throwable $e) {
    // Skip DB errors on fresh installs
    $topProducts = [];
}

include __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero hero-full">
        <div class="hero-visual">
            <div class="slides">
                <div class="slide" style="background-image:url('<?= asset('assets/img/hero1.jpg') ?>')"></div>
                <div class="slide" style="background-image:url('<?= asset('assets/img/hero2.jpg') ?>')"></div>
                <div class="slide" style="background-image:url('<?= asset('assets/img/hero3.jpg') ?>')"></div>
            </div>
            <div class="carousel-dots" aria-label="Hero slider">
                <button class="active" aria-label="Slide 1"></button>
                <button aria-label="Slide 2"></button>
                <button aria-label="Slide 3"></button>
            </div>
        </div>
    </section>

    <section class="section" id="product-month">
        <div class="container text-center">
            <h2 class="title">Product of the Month</h2>
            <p class="subtitle">Top 3 juices with the most buyers.</p>
            <div class="product-grid product-grid-centered">
                <?php if (!empty($topProducts)): ?>
                    <?php foreach ($topProducts as $p): ?>
                        <article class="product-card">
                            <a href="<?= url('product_detail.php?id=' . $p['id']) ?>">
                                <img src="<?= htmlspecialchars(asset(ltrim($p['image'] ?? 'assets/img/placeholder.svg', '/'))) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                            </a>
                            <div class="content">
                                <h3><?= htmlspecialchars($p['name']) ?></h3>
                                <div class="price">Rp. <?= number_format($p['price'], 0, ',', '.') ?></div>
                                <form action="<?= url('cart.php') ?>" method="post">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <div class="qty-input">
                                        <button type="button" data-qty-btn="dec" data-target="qty-top-<?= $p['id'] ?>">-</button>
                                        <input id="qty-top-<?= $p['id'] ?>" type="number" name="qty" value="1" min="1">
                                        <button type="button" data-qty-btn="inc" data-target="qty-top-<?= $p['id'] ?>">+</button>
                                    </div>
                                    <button class="btn" type="submit" name="add_to_cart">Buy</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="subtitle">No orders yet — once customers start buying, top products will appear here.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section" id="benefits">
        <div class="container">
            <h2 class="title text-center">Benefits</h2>
            <p class="subtitle text-center">The Benefits of Juices from FruityDay</p>
            <div class="benefits">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 64 64" width="48" height="48" fill="none" stroke="#0f4418" stroke-width="2">
                            <circle cx="32" cy="32" r="28"/>
                            <path d="M32 18v28M20 32c0-6.6 5.4-12 12-12s12 5.4 12 12-5.4 12-12 12"/>
                            <path d="M26 26c0 0 2-4 6-4s6 4 6 4"/>
                        </svg>
                    </div>
                    <h4>Digestive Health</h4>
                    <p>Natural enzymes and fibers keep your gut balanced and happy.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 64 64" width="48" height="48" fill="none" stroke="#0f4418" stroke-width="2">
                            <path d="M32 8c-13.3 0-24 10.7-24 24s10.7 24 24 24 24-10.7 24-24"/>
                            <path d="M32 8c8 0 16 8 16 24"/>
                            <circle cx="32" cy="32" r="8"/>
                            <path d="M32 24v-8M40 32h8M32 40v8M24 32h-8"/>
                        </svg>
                    </div>
                    <h4>Immune Support</h4>
                    <p>Vitamin-packed fruits strengthen your immune system daily.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 64 64" width="48" height="48" fill="none" stroke="#0f4418" stroke-width="2">
                            <path d="M32 56V32"/>
                            <path d="M20 44l12-12 12 12"/>
                            <path d="M16 24c0-8.8 7.2-16 16-16s16 7.2 16 16"/>
                            <circle cx="32" cy="24" r="6"/>
                        </svg>
                    </div>
                    <h4>Energy Boost</h4>
                    <p>Clean, natural energy—perfect for mornings and post-workout.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <svg viewBox="0 0 64 64" width="48" height="48" fill="none" stroke="#0f4418" stroke-width="2">
                            <circle cx="32" cy="32" r="24"/>
                            <circle cx="32" cy="32" r="12"/>
                            <circle cx="32" cy="32" r="4"/>
                            <path d="M32 8v8M32 48v8M8 32h8M48 32h8"/>
                        </svg>
                    </div>
                    <h4>Antioxidant Power</h4>
                    <p>Fight free radicals, support glowing skin, and feel amazing.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section tagline-section">
        <div class="container">
            <div class="tagline-grid">
                <div class="tagline-content">
                    <h2 class="title tagline-title">"Sehari Satu Botol Bahagia"</h2>
                    <p class="tagline-text">
                        Start your day with the freshness you deserve. At FruityDay, we craft every bottle using 100% natural fruits, cold-pressed to preserve vitamins, taste, and aroma. Our mission is simple, to bring healthy, delicious, and ready-to-drink juice straight to your hands.
                    </p>
                    <a class="btn" href="<?= url('product.php') ?>">Shop Now</a>
                </div>
                <div class="tagline-image">
                    <img src="<?= asset('assets/img/bawah.jpg') ?>" alt="FruityDay juice bottles">
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
