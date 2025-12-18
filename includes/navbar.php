<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/app.php';

$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['qty'];
    }
}

$activePage = $activePage ?? '';
$isAdmin = !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? 'user') === 'admin');
?>

<div class="navbar-wrapper">
    <div class="container navbar">
        <a class="brand" href="<?= url('index.php') ?>">
            <img src="<?= asset('assets/img/logo.png') ?>" alt="FruityDay logo" class="logo" />
            FruityDay
        </a>

        <nav class="nav-links" aria-label="Main navigation">
            <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="<?= url('index.php') ?>">Home</a>
            <a class="<?= $activePage === 'product' ? 'active' : '' ?>" href="<?= url('product.php') ?>">Product</a>
            <a class="<?= $activePage === 'about' ? 'active' : '' ?>" href="<?= url('about.php') ?>">About</a>
            <a class="<?= $activePage === 'contact' ? 'active' : '' ?>" href="<?= url('contact.php') ?>">Contact</a>
            <?php if ($isAdmin): ?>
                <a class="<?= $activePage === 'admin' ? 'active' : '' ?>" href="<?= url('admin/dashboard.php') ?>">Admin</a>
            <?php endif; ?>
        </nav>

        <div class="nav-actions">
            <form class="search-box" role="search" action="<?= url('product.php') ?>" method="get">
                <input type="text" name="search" placeholder="Search juices..." aria-label="Search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                <button type="submit" aria-label="Search">
                    <svg fill="none" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </button>
            </form>

            <a class="icon-btn" href="<?= isset($_SESSION['user']) ? url('profile.php') : url('login.php') ?>" aria-label="Profile">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#e66f0a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 12a5 5 0 100-10 5 5 0 000 10z"></path>
                    <path d="M20 22a8 8 0 10-16 0"></path>
                </svg>
            </a>

            <a class="icon-btn" href="<?= url('cart.php') ?>" aria-label="Cart">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#e66f0a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 001.98 1.61h9.72a2 2 0 001.98-1.61L23 6H6"></path>
                </svg>
                <?php if ($cartCount > 0): ?>
                    <span class="badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</div>
