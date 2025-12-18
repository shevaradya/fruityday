<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
$pageTitle = 'Edit Product | Admin | FruityDay';
$activePage = 'admin';
$adminPage = 'edit';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? 'user') !== 'admin') {
    header('Location: ' . url('login.php'));
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
} catch (Throwable $e) {
    $product = null;
}

if (!$product) {
    echo "Product not found.";
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = (int) ($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    $imageMain = $product['image'];
    $image2 = $product['image_2'] ?? null;
    $image3 = $product['image_3'] ?? null;
    $image4 = $product['image_4'] ?? null;

    $uploadDir = __DIR__ . '/../assets/img/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $uploadOne = function (string $field) use ($uploadDir) {
        if (empty($_FILES[$field]['tmp_name'])) {
            return null;
        }
        $filename = uniqid('product_') . '-' . basename($_FILES[$field]['name']);
        $target = $uploadDir . '/' . $filename;
        if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
            return 'assets/img/uploads/' . $filename;
        }
        return null;
    };

    if ($path = $uploadOne('image_main')) {
        $imageMain = $path;
    }
    if ($path = $uploadOne('image_2')) {
        $image2 = $path;
    }
    if ($path = $uploadOne('image_3')) {
        $image3 = $path;
    }
    if ($path = $uploadOne('image_4')) {
        $image4 = $path;
    }

    if ($name && $price > 0) {
        try {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ?, image = ?, image_2 = ?, image_3 = ?, image_4 = ? WHERE id = ?");
            $stmt->execute([$name, $price, $description, $imageMain, $image2, $image3, $image4, $id]);
            $message = 'Product updated.';
            $product = array_merge($product, [
                'name' => $name,
                'price' => $price,
                'description' => $description,
                'image' => $imageMain,
                'image_2' => $image2,
                'image_3' => $image3,
                'image_4' => $image4,
            ]);
        } catch (Throwable $e) {
            $error = 'Update failed.';
        }
    } else {
        $error = 'Name and price are required.';
    }
}

include __DIR__ . '/../includes/header.php';
?>

<main class="section">
    <div class="container admin-layout">
        <aside class="admin-sidebar">
            <strong>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></strong>
            <a class="<?= $adminPage === 'dashboard' ? 'active' : '' ?>" href="<?= url('admin/dashboard.php') ?>">Dashboard</a>
            <a class="<?= $adminPage === 'add' ? 'active' : '' ?>" href="<?= url('admin/add_product.php') ?>">Add Product</a>
            <a href="<?= url('logout.php') ?>">Logout</a>
        </aside>

        <section class="admin-content">
            <h1 class="title">Edit Product</h1>
            <?php if ($message): ?><div class="alert success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" required value="<?= htmlspecialchars($product['name']) ?>">
                </div>
                <div class="form-group">
                    <label for="price">Price (Rp)</label>
                    <input id="price" name="price" type="number" min="0" required value="<?= $product['price'] ?>">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="image_main">Featured Image (primary)</label>
                    <input id="image_main" name="image_main" type="file" accept="image/*">
                    <p class="subtitle">Current: <?= htmlspecialchars($product['image']) ?></p>
                </div>
                <div class="form-group">
                    <label for="image_2">Side Image 1</label>
                    <input id="image_2" name="image_2" type="file" accept="image/*">
                    <p class="subtitle">Current: <?= htmlspecialchars($product['image_2'] ?? '') ?></p>
                </div>
                <div class="form-group">
                    <label for="image_3">Side Image 2</label>
                    <input id="image_3" name="image_3" type="file" accept="image/*">
                    <p class="subtitle">Current: <?= htmlspecialchars($product['image_3'] ?? '') ?></p>
                </div>
                <div class="form-group">
                    <label for="image_4">Side Image 3</label>
                    <input id="image_4" name="image_4" type="file" accept="image/*">
                    <p class="subtitle">Current: <?= htmlspecialchars($product['image_4'] ?? '') ?></p>
                </div>
                <button class="btn" type="submit">Update</button>
            </form>
        </section>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

