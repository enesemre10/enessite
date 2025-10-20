<?php
// Güvenlik ve veritabanı bağlantısı
include 'auth_check.php';
include '../includes/db.php';

// Gerekli verileri URL'den al
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$new_role = isset($_GET['role']) ? intval($_GET['role']) : 0;

// Gelen rol değerinin geçerli olduğundan emin ol (sadece 0 veya 1 olabilir)
if ($user_id > 0 && ($new_role === 0 || $new_role === 1)) {
    
    // Kendi admin yetkisini kaldırmasını engelle (önemli güvenlik önlemi)
    if ($user_id == $_SESSION['admin_id'] && $new_role === 0) {
        header("Location: manage_users.php?status=cannot_demote_self");
        exit();
    }

    // Veritabanını güncelle
    $stmt = $conn->prepare("UPDATE users SET is_admin = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_role, $user_id);
    
    if ($stmt->execute()) {
        header("Location: manage_users.php?status=role_updated");
    } else {
        header("Location: manage_users.php?status=error");
    }
} else {
    header("Location: manage_users.php?status=invalid_data");
}
exit();
?>