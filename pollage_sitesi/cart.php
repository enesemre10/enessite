<?php
include 'includes/header.php';
include 'includes/db.php';

$cart_items = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = [];
    foreach ($_SESSION['cart'] as $variant_id => $quantity) {
        list($id, $size) = explode('-', $variant_id);
        $product_ids[] = (int)$id;
    }
    
    if (!empty($product_ids)) {
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        $stmt = $conn->prepare("SELECT id, name, price, image_front FROM products WHERE id IN ($placeholders)");
        $types = str_repeat('i', count($product_ids));
        $stmt->bind_param($types, ...$product_ids);
        $stmt->execute();
        $result = $stmt->get_result();
        $products_data = [];
        while ($row = $result->fetch_assoc()) {
            $products_data[$row['id']] = $row;
        }

        foreach ($_SESSION['cart'] as $variant_id => $quantity) {
            list($id, $size) = explode('-', $variant_id);
            if (isset($products_data[$id])) {
                $product = $products_data[$id];
                $subtotal = $product['price'] * $quantity;
                $total_price += $subtotal;
                $cart_items[] = [
                    'variant_id' => $variant_id,
                    'id' => $id,
                    'name' => $product['name'],
                    'size' => $size,
                    'price' => $product['price'],
                    'quantity' => $quantity,
                    'image' => $product['image_front'],
                    'subtotal' => $subtotal
                ];
            }
        }
    }
}
?>

<div class="page-container cart-page">
    <h1>Alışveriş Sepetim</h1>

    <?php if (empty($cart_items)): ?>
        <div class="cart-empty">
            <p>Sepetinizde henüz ürün bulunmamaktadır.</p>
            <a href="products.php" class="btn">Alışverişe Başla</a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <table>
                    <thead>
                        <tr>
                            <th class="product-column">Ürün</th>
                            <th>Birim Fiyat</th>
                            <th>Adet</th>
                            <th>Toplam</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td class="item-name">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="" class="item-image">
                                    <div>
                                        <?php echo htmlspecialchars($item['name']); ?>
                                        <small>Beden: <?php echo htmlspecialchars($item['size']); ?></small>
                                    </div>
                                </td>
                                <td class="item-price"><?php echo number_format($item['price'], 2, ',', '.'); ?> TL</td>
                                <td class="item-quantity"><?php echo $item['quantity']; ?></td>
                                <td class="item-subtotal"><?php echo number_format($item['subtotal'], 2, ',', '.'); ?> TL</td>
                                <td class="item-remove">
                                    <a href="cart_action.php?action=remove&variant_id=<?php echo $item['variant_id']; ?>" class="remove-btn">Kaldır</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="cart-summary">
                <h2>Sipariş Özeti</h2>
                <div class="summary-row">
                    <span>Ara Toplam</span>
                    <span><?php echo number_format($total_price, 2, ',', '.'); ?> TL</span>
                </div>
                <div class="summary-row total">
                    <span>Genel Toplam</span>
                    <span><?php echo number_format($total_price, 2, ',', '.'); ?> TL</span>
                </div>
                <a href="checkout_placeholder.php" class="btn checkout-btn">Siparişi Tamamla</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>