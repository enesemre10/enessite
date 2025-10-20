<?php
// Sayfa ayarları
$active_page = 'orders'; // Yan menüde 'Siparişleri Yönet' sekmesini aktif tutar
$page_title = 'Sipariş Detayları';

// Header'ı dahil et (güvenlik, db bağlantısı vb. içinde)
include 'admin_header.php';

// 1. URL'den Sipariş ID'sini Güvenli Bir Şekilde Al
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Geçersiz sipariş ID'si.</p>";
    include 'admin_footer.php';
    exit();
}
$order_id = intval($_GET['id']);

// 2. Veritabanından İlgili Siparişi Çek
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Sipariş bulunamadı.</p>";
    include 'admin_footer.php';
    exit();
}

$order = $result->fetch_assoc();

// 3. JSON Formatındaki Ürün Detaylarını PHP Dizisine Çevir
// json_decode'un ikinci parametresini 'true' yapmak, sonucu bir obje yerine
// bir anahtar-değer dizisi olarak almamızı sağlar.
$order_items = json_decode($order['order_details'], true);

?>

<div class="order-details-container">
    <div class="order-summary-box">
        <h4>Sipariş Bilgileri</h4>
        <p><strong>Sipariş No:</strong> #<?php echo $order['id']; ?></p>
        <p><strong>Tarih:</strong> <?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></p>
        <p><strong>Durum:</strong> <span class="status-<?php echo htmlspecialchars($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></p>
        <p><strong>Genel Toplam:</strong> <?php echo number_format($order['total_amount'], 2, ',', '.'); ?> TL</p>
        <p><strong>Müşteri:</strong> <?php echo $order['user_id'] ? 'Kayıtlı Kullanıcı (ID: '.$order['user_id'].')' : 'Misafir'; ?></p>
    </div>

    <div class="admin-table-container">
        <h4>Sipariş İçeriği</h4>
        <table>
            <thead>
                <tr>
                    <th>Ürün Adı</th>
                    <th>Adet</th>
                    <th>Birim Fiyat</th>
                    <th>Ara Toplam</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($order_items)): ?>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($item['price'], 2, ',', '.'); ?> TL</td>
                            <td><?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?> TL</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">Bu siparişe ait ürün detayı bulunamadı.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Footer'ı dahil et
include 'admin_footer.php';
?>