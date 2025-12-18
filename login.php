<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Login | FruityDay';
$activePage = '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['user'])) {
    // Already logged in, send based on role
    if (($_SESSION['user']['role'] ?? 'user') === 'admin') {
        header('Location: ' . url('admin/dashboard.php'));
    } else {
        header('Location: ' . url('profile.php'));
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        $valid = false;
        if ($user) {
            // Allow plain-text or legacy hashed passwords
            if ($password === $user['password']) {
                $valid = true;
            } elseif (password_verify($password, $user['password'])) {
                $valid = true;
            }
        }
        if ($valid) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'] ?? 'user',
            ];
            // Single login page: redirect admins to dashboard, others to profile
            if (($user['role'] ?? 'user') === 'admin') {
                header('Location: ' . url('admin/dashboard.php'));
            } else {
                header('Location: ' . url('profile.php'));
            }
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    } catch (Throwable $e) {
        $error = 'Login failed. Please try again.';
    }
}

include __DIR__ . '/includes/header.php';
?>

<main class="section">
    <div class="auth-card">
        <h1 class="title">Welcome Back</h1>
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
            <p class="subtitle" style="margin-top:12px;">New here? <a href="<?= url('register.php') ?>">Create account</a></p>
        </form>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

