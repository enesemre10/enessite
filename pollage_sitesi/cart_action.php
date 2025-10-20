<?php
session_start();

// Sepet oturumu yoksa oluştur
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$redirect_to = $_SERVER['HTTP_REFERER'] ?? 'index.php';

// Formdan (POST) gelen verileri işle
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? null;
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : null;
    $size = isset($_POST['selected_size']) ? trim($_POST['selected_size']) : null;

    if ($action === 'add' && $product_id && $size) {
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        // Varyant için benzersiz bir anahtar oluştur: "urunID-Beden" (örn: "5-M")
        $variant_id = $product_id . '-' . $size;

        if (isset($_SESSION['cart'][$variant_id])) {
            $_SESSION['cart'][$variant_id] += $quantity;
        } else {
            $_SESSION['cart'][$variant_id] = $quantity;
        }
    } 
    // Not: Güncelleme ve kaldırma linkten (GET) geleceği için burada değil.
}

// Linkten (GET) gelen verileri işle
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = $_GET['action'] ?? null;
    $variant_id = $_GET['variant_id'] ?? null; // Artık 'id' yerine 'variant_id' kullanıyoruz

    if ($action === 'remove' && $variant_id) {
        if (isset($_SESSION['cart'][$variant_id])) {
            unset($_SESSION['cart'][$variant_id]);
        }
        $redirect_to = 'cart.php';
    }
}

header('Location: ' . $redirect_to);
exit();
?>