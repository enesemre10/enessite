<?php
// Güvenlik ve veritabanı bağlantısı
include 'auth_check.php';
include '../includes/db.php';

// Silinecek ürünün ID'sini al
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_products.php?status=error");
    exit();
}
$product_id = intval($_GET['id']);

// 1. Veritabanından silmeden önce resimlerin yollarını al
$stmt_select = $conn->prepare("SELECT image_front, image_back FROM products WHERE id = ?");
$stmt_select->bind_param("i", $product_id);
$stmt_select->execute();
$result = $stmt_select->get_result();
if ($product = $result->fetch_assoc()) {
    // 2. Resim dosyalarını sunucudan sil
    if (file_exists('../' . $product['image_front'])) {
        unlink('../' . $product['image_front']);
    }
    if (file_exists('../' . $product['image_back'])) {
        unlink('../' . $product['image_back']);
    }
}

// 3. Ürünü veritabanından sil
$stmt_delete = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt_delete->bind_param("i", $product_id);

if ($stmt_delete->execute()) {
    header("Location: manage_products.php?status=deleted");
} else {
    header("Location: manage_products.php?status=error");
}
exit();
?>