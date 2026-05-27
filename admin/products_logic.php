<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;
$msg = '';

// Handle CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category = $_POST['category'] ?? '';
    $status = $_POST['status'] ?? 'published';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $image_url = $_POST['existing_image'] ?? '';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "../uploads/products/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);
        $file_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_ext;
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_url = 'uploads/products/' . $file_name;
        }
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO products (shop_id, name, description, price, category, image_url, status, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([SHOP_ID, $name, $description, $price, $category, $image_url, $status, $is_featured]);
        header('Location: products.php?msg=Product added');
        exit;
    } elseif ($action === 'edit') {
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, image_url=?, status=?, is_featured=? WHERE id=? AND shop_id=?");
        $stmt->execute([$name, $description, $price, $category, $image_url, $status, $is_featured, $id, SHOP_ID]);
        header('Location: products.php?msg=Product updated');
        exit;
    }
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=? AND shop_id=?");
    $stmt->execute([$id, SHOP_ID]);
    header('Location: products.php?msg=Product deleted');
    exit;
}

// Fetch data for view
$products = [];
$product = null;
if ($action === 'list') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE shop_id = ? ORDER BY created_at DESC");
    $stmt->execute([SHOP_ID]);
    $products = $stmt->fetchAll();
} elseif ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND shop_id = ?");
    $stmt->execute([$id, SHOP_ID]);
    $product = $stmt->fetch();
}

?>