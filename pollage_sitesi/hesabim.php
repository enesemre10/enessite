<?php
// Header'ı dahil et. Bu, session_start() fonksiyonunu da çağırır.
include 'includes/header.php';

// GÜVENLİK KONTROLÜ: Kullanıcı giriş yapmamışsa, onu login sayfasına yönlendir.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Giriş yapmış kullanıcının ID'sini al
$user_id = $_SESSION['user_id'];

// Veritabanından bu kullanıcıya ait tüm siparişleri çek
include 'includes/db.php';
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders_result = $stmt->get_result();
?>

<div class="page-container account-page">
    <h1>Hesabım</h1>
    
    <div class="account-content">
        <div class="account-sidebar">
            <h4>Merhaba, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h4>
            <ul>
                <li class="active"><a href="hesabim.php">Siparişlerim</a></li>
                <li><a href="logout.php">Çıkış Yap</a></li>
            </ul>
        </div>

        <div class="account-main">
            <h2>Sipariş Geçmişim</h2>
            <?php if ($orders_result->num_rows > 0): ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Sipariş No</th>
                            <th>Tarih</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo date('d.m.Y', strtotime($order['created_at'])); ?></td>
                                <td><?php echo number_format($order['total_amount'], 2, ',', '.'); ?> TL</td>
                                <td><span class="status-<?php echo htmlspecialchars($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                <td>
                                    <a href="siparis_detay.php?id=<?php echo $order['id']; ?>" class="btn-small">Detayları Gör</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Henüz hiç sipariş vermediniz.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>