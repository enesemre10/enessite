<?php
include 'includes/header.php';
include 'includes/db.php';

// ... (Sepet kontrolü ve sepet bilgilerini çekme kısmı yukarıdaki cart.php'ye benzer) ...
// Bu bölümü basitleştirerek yeniden yazıyoruz
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit();
}

$cart_items_for_order = [];
$total_price = 0;

// Tek sorguyla tüm ürünlerin ana bilgilerini alalım
$product_ids = array_unique(array_map(function($variant_id) { return (int)explode('-', $variant_id)[0]; }, array_keys($_SESSION['cart'])));
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$stmt = $conn->prepare("SELECT id, name, price FROM products WHERE id IN ($placeholders)");
$types = str_repeat('i', count($product_ids));
$stmt->bind_param($types, ...$product_ids);
$stmt->execute();
$products_data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$products_by_id = array_column($products_data, null, 'id');

// Sipariş detaylarını oluştur ve stok kontrolü yap
foreach ($_SESSION['cart'] as $variant_id => $quantity) {
    list($product_id, $size) = explode('-', $variant_id);
    $product_id = (int)$product_id;

    // Stok kontrolü
    $variant_stmt = $conn->prepare("SELECT stock FROM product_variants WHERE product_id = ? AND size = ?");
    $variant_stmt->bind_param("is", $product_id, $size);
    $variant_stmt->execute();
    $variant_stock = $variant_stmt->get_result()->fetch_assoc()['stock'];

    if ($variant_stock < $quantity) {
        die("Üzgünüz, '" . htmlspecialchars($products_by_id[$product_id]['name']) . " - Beden: " . $size . "' adlı ürün için stok yetersiz kaldı.");
    }
    
    $price = $products_by_id[$product_id]['price'];
    $total_price += $price * $quantity;
    
    $cart_items_for_order[] = [
        'id' => $product_id,
        'name' => $products_by_id[$product_id]['name'],
        'size' => $size,
        'quantity' => $quantity,
        'price' => $price
    ];
}

// Siparişi veritabanına kaydet
$user_id = $_SESSION['user_id'] ?? null;
$order_details_json = json_encode($cart_items_for_order, JSON_UNESCAPED_UNICODE);
$insert_stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, order_details, status) VALUES (?, ?, ?, 'paid')");
$insert_stmt->bind_param("ids", $user_id, $total_price, $order_details_json);
$insert_stmt->execute();
$order_id = $conn->insert_id;

// Stokları düşür
if ($order_id > 0) {
    foreach ($cart_items_for_order as $item) {
        $update_stock_stmt = $conn->prepare("UPDATE product_variants SET stock = stock - ? WHERE product_id = ? AND size = ?");
        $update_stock_stmt->bind_param("iis", $item['quantity'], $item['id'], $item['size']);
        $update_stock_stmt->execute();
    }
}

// Sepeti temizle ve yönlendir
unset($_SESSION['cart']);
header("Location: order_success.php?order_id=" . $order_id);
exit();
?>