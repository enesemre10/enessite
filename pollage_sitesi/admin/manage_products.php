<?php
// Sayfa ayarları
$active_page = 'products';
$page_title = 'Ürün Yönetimi';
include 'admin_header.php';

// Geri bildirim mesajları için mantık
$status_message = '';
if (isset($_GET['status'])) {
    // ... (mesaj kodları aynı kalacak, buraya eklemiyorum)
    switch ($_GET['status']) {
        case 'success':
            $status_message = '<p class="message success">Yeni ürün başarıyla eklendi.</p>';
            break;
        case 'updated':
            $status_message = '<p class="message success">Ürün başarıyla güncellendi.</p>';
            break;
        case 'deleted':
            $status_message = '<p class="message success">Ürün başarıyla silindi.</p>';
            break;
        case 'error':
            $status_message = '<p class="message error">Bir hata oluştu.</p>';
            break;
    }
}

// ===== DEĞİŞİKLİK BURADA BAŞLIYOR =====
// SQL Sorgusu: 'products' tablosunu 'product_variants' tablosuyla birleştir (JOIN),
// her ürün için tüm beden stoklarını topla (SUM) ve 'total_stock' olarak adlandır.
$products_result = $conn->query("
    SELECT p.*, SUM(pv.stock) as total_stock
    FROM products p
    LEFT JOIN product_variants pv ON p.id = pv.product_id
    GROUP BY p.id
    ORDER BY p.created_at DESC
");
// ===== DEĞİŞİKLİK BURADA BİTİYOR =====
?>

<div class="admin-table-container">
    <?php echo $status_message; ?>

    <div class="table-header">
        <h3>Tüm Ürünler</h3>
        <a href="add_product.php" class="btn">Yeni Ürün Ekle</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Resim</th>
                <th>Ürün Adı</th>
                <th>Fiyat</th>
                <th>Toplam Stok</th> <th>Kategori</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($products_result->num_rows > 0): ?>
                <?php while ($product = $products_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td>
                            <img src="../<?php echo htmlspecialchars($product['image_front']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumbnail">
                        </td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo number_format($product['price'], 2, ',', '.'); ?> TL</td>
                        
                        <td><?php echo $product['total_stock'] ?? 0; ?></td>
                        
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td class="actions">
                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn-small btn-edit">Düzenle</a>
                            <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Bu ürünü kalıcı olarak silmek istediğinizden emin misiniz?');">Sil</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Henüz hiç ürün eklenmemiş.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
include 'admin_footer.php';
?>