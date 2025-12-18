<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Profile | FruityDay';
$activePage = '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user'])) {
    header('Location: ' . url('login.php'));
    exit;
}

$user = $_SESSION['user'];
$message = '';
$error = '';

try {
    $pdo = getPDO();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name && $email) {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $user['id']]);
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $user = $_SESSION['user'];
            $message = 'Profile updated.';
        } else {
            $error = 'Name and email are required.';
        }
    }

    // Count orders
    $orderCountStmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
    $orderCountStmt->execute([$user['id']]);
    $orderCount = $orderCountStmt->fetchColumn();

    // Total spent
    $totalSpentStmt = $pdo->prepare("SELECT COALESCE(SUM(total), 0) FROM orders WHERE user_id = ?");
    $totalSpentStmt->execute([$user['id']]);
    $totalSpent = $totalSpentStmt->fetchColumn();

} catch (Throwable $e) {
    $orderCount = 0;
    $totalSpent = 0;
    $error = 'Could not load profile data.';
}

include __DIR__ . '/includes/header.php';
?>

<main class="section profile-page">
    <div class="container">
        <div class="profile-header">
            <div class="profile-avatar">
                <span><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
            </div>
            <div class="profile-info">
                <h1 class="title"><?= htmlspecialchars($user['name']) ?></h1>
                <p class="subtitle"><?= htmlspecialchars($user['email']) ?></p>
            </div>
        </div>

        <div class="profile-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#e66f0a" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <span class="stat-number"><?= $orderCount ?></span>
                    <span class="stat-label">Total Orders</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#0f6b1d" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <span class="stat-number">Rp. <?= number_format($totalSpent, 0, ',', '.') ?></span>
                    <span class="stat-label">Total Spent</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#e66f0a" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <span class="stat-number"><?= ucfirst($user['role'] ?? 'user') ?></span>
                    <span class="stat-label">Account Type</span>
                </div>
            </div>
        </div>

        <div class="profile-grid">
            <div class="profile-card">
                <h3>
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    Account Settings
                </h3>
                <?php if ($message): ?>
                    <div class="alert success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input id="name" name="name" type="text" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input id="email" name="email" type="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <button class="btn" type="submit" name="update_profile">Save Changes</button>
                </form>
            </div>

            <div class="profile-card">
                <h3>
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                        <line x1="1" y1="10" x2="23" y2="10"/>
                    </svg>
                    Quick Actions
                </h3>
                <div class="quick-actions">
                    <a href="<?= url('orders.php') ?>" class="action-btn">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                            <polyline points="10 9 9 9 8 9"/>
                        </svg>
                        <span>Order History</span>
                    </a>
                    <a href="<?= url('cart.php') ?>" class="action-btn">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 001.98 1.61h9.72a2 2 0 001.98-1.61L23 6H6"/>
                        </svg>
                        <span>My Cart</span>
                    </a>
                    <a href="<?= url('product.php') ?>" class="action-btn">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <span>Browse Products</span>
                    </a>
                    <a href="<?= url('logout.php') ?>" class="action-btn logout">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
