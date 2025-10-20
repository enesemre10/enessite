<?php
// Sayfa ayarları
$active_page = 'orders';
$page_title = 'Sipariş Yönetimi';

// Header'ı dahil et (güvenlik, db bağlantısı vb. içinde)
include 'admin_header.php';

// ===== YENİ EKLENEN BÖLÜM BURASI =====
// Bu bölüm, URL'deki "?status=updated" gibi bir "notu" okur ve
// kullanıcıya bir geri bildirim mesajı hazırlar.
$status_message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'updated') {
        $status_message = '<p class="message success">Sipariş durumu başarıyla güncellendi.</p>';
    } elseif ($_GET['status'] == 'error') {
        $status_message = '<p class="message error">İşlem sırasında bir hata oluştu.</p>';
    } elseif ($_GET['status'] == 'invalid_data') {
        $status_message = '<p class="message error">Geçersiz veri gönderildi.</p>';
    }
}
// ===== YENİ BÖLÜM BİTTİ =====

// Veritabanından tüm siparişleri en yeniden eskiye doğru çek
$orders_result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<div class="admin-table-container">
    
    <?php 
    // Hazırladığımız geri bildirim mesajını burada ekrana basıyoruz.
    echo $status_message; 
    ?>

    <table>
        <thead>
            <tr>
                <th>Sipariş No</th>
                <th>Müşteri ID</th>
                <th>Tutar</th>
                <th>Durum</th>
                <th>Sipariş Tarihi</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders_result->num_rows > 0): ?>
                <?php while ($order = $orders_result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo $order['user_id'] ? $order['user_id'] : 'Misafir'; ?></td>
                        <td><?php echo number_format($order['total_amount'], 2, ',', '.'); ?> TL</td>
                        <td>
                            <form action="update_order_status.php" method="POST" class="status-form">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="status-select">
                                    <option value="pending" <?php if($order['status'] == 'pending') echo 'selected'; ?>>Beklemede</option>
                                    <option value="paid" <?php if($order['status'] == 'paid') echo 'selected'; ?>>Ödendi</option>
                                    <option value="shipped" <?php if($order['status'] == 'shipped') echo 'selected'; ?>>Kargolandı</option>
                                    <option value="cancelled" <?php if($order['status'] == 'cancelled') echo 'selected'; ?>>İptal Edildi</option>
                                </select>
                                <button type="submit" class="btn-small btn-update-status">Güncelle</button>
                            </form>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn-small">Detayları Gör</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Henüz hiç sipariş yok.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
// Footer'ı dahil et
include 'admin_footer.php';
?>