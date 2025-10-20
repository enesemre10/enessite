<?php
// Sayfa ile ilgili ayarları yapıyoruz
$active_page = 'dashboard';
$page_title = 'Kontrol Paneli';

// Header'ı dahil ediyoruz
include 'admin_header.php';

// Veritabanından istatistikleri çekiyoruz
$total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];
$total_products = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
$total_users = $conn->query("SELECT COUNT(*) FROM users WHERE is_admin = 0")->fetch_row()[0];
?>

<div class="dashboard-stats">
    <div class="stat-card">
        <h4>Toplam Sipariş</h4>
        <p><?php echo $total_orders; ?></p>
    </div>
    <div class="stat-card">
        <h4>Toplam Ürün</h4>
        <p><?php echo $total_products; ?></p>
    </div>
    <div class="stat-card">
        <h4>Toplam Müşteri</h4>
        <p><?php echo $total_users; ?></p>
    </div>
</div>
        
<?php
// Footer'ı dahil ediyoruz
include 'admin_footer.php';
?>