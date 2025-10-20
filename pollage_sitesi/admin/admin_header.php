<?php
// Bu dosyanın dahil edildiği her sayfada güvenlik kontrolü ve session başlatma otomatik olarak yapılır.
include 'auth_check.php';
include '../includes/db.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Paneli</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin_style.css"> 
</head>
<body>

<div class="admin-wrapper">
    <div class="admin-sidebar">
        <h3>POLLAGE | ADMIN</h3>
        <ul>
            <li class="<?php echo ($active_page == 'dashboard') ? 'active' : ''; ?>"><a href="index.php">Kontrol Paneli</a></li>
            <li class="<?php echo ($active_page == 'orders') ? 'active' : ''; ?>"><a href="manage_orders.php">Siparişleri Yönet</a></li>
            <li class="<?php echo ($active_page == 'products') ? 'active' : ''; ?>"><a href="manage_products.php">Ürünleri Yönet</a></li>
            
            <li class="<?php echo ($active_page == 'users') ? 'active' : ''; ?>"><a href="manage_users.php">Kullanıcıları Yönet</a></li>
            
            <li><a href="../index.php" target="_blank">Siteyi Görüntüle</a></li>
            <li><a href="logout.php">Çıkış Yap</a></li>
        </ul>
    </div>
    <div class="admin-content">
        <div class="admin-header">
            <h2><?php echo $page_title ?? 'Kontrol Paneli'; ?></h2>
            <p>Hoş Geldin, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</p>
        </div>