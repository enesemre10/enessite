<?php
// Güvenlik ve veritabanı bağlantısı
include 'auth_check.php';
include '../includes/db.php';

// Sadece POST metodu ile gelindiyse işlem yap
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Formdan gelen verileri al
    $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    $new_status = $_POST['status'] ?? '';

    // Gelen durumun geçerli olup olmadığını kontrol et (güvenlik için)
    $allowed_statuses = ['pending', 'paid', 'shipped', 'cancelled'];

    if ($order_id > 0 && in_array($new_status, $allowed_statuses)) {
        // Veritabanını güncelle
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        
        if ($stmt->execute()) {
            // Başarılı olursa, başarı mesajıyla geri yönlendir
            header("Location: manage_orders.php?status=updated");
        } else {
            // Başarısız olursa, hata mesajıyla geri yönlendir
            header("Location: manage_orders.php?status=error");
        }
    } else {
        // Geçersiz veri gelirse, hata mesajıyla geri yönlendir
        header("Location: manage_orders.php?status=invalid_data");
    }
} else {
    // POST metodu dışında bir yolla gelinirse, direkt geri yönlendir
    header("Location: manage_orders.php");
}
exit();
?>