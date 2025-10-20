<?php
// Güvenlik ve veritabanı bağlantısı
include 'auth_check.php';
include '../includes/db.php';

// Silinecek kullanıcının ID'sini al
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id > 0) {
    // Kendi kendini silmesini engelle (güvenlik)
    if ($user_id == $_SESSION['admin_id']) {
        header("Location: manage_users.php?status=cannot_delete_self");
        exit();
    }
    
    // Kullanıcıyı veritabanından sil
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        header("Location: manage_users.php?status=deleted");
    } else {
        header("Location: manage_users.php?status=error");
    }
} else {
    header("Location: manage_users.php?status=invalid_data");
}
exit();
?>