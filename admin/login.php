<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
$pageTitle = 'Admin Login | FruityDay';
$activePage = '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['admin'])) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        // Hard-coded fallback admin for local use
        if ($email === 'admin@fruityday.com' && $password === 'admin123') {
            $_SESSION['admin'] = ['id' => 0, 'name' => 'Admin Fruity', 'email' => $email];
            header('Location: ' . url('admin/dashboard.php'));
            exit;
        }

        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT id, name, email, password FROM admin WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        $valid = false;
        if ($admin) {
            // Allow plain-text or legacy hashed passwords
            if ($password === $admin['password']) {
                $valid = true;
            } elseif (password_verify($password, $admin['password'])) {
                $valid = true;
            }
        }
        if ($valid) {
            $_SESSION['admin'] = ['id' => $admin['id'], 'name' => $admin['name'], 'email' => $admin['email']];
            header('Location: ' . url('admin/dashboard.php'));
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    } catch (Throwable $e) {
        $error = 'Login failed.';
    }
}

include __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="auth-card">
        <h1 class="title">Admin Login</h1>
        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <button class="btn" type="submit">Login</button>
            <p class="subtitle" style="margin-top:12px;"><a href="<?= url('index.php') ?>">Back to site</a></p>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

