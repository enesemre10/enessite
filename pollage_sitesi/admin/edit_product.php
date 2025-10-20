<?php
$active_page = 'products';
$page_title = 'Ürünü Düzenle';
include 'admin_header.php';

// 1. URL'den düzenlenecek ürünün ID'sini al
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}
$product_id = intval($_GET['id']);

// 2. Form gönderildiğinde (güncelleme işlemi)
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ana ürün bilgilerini al
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category = $_POST['category'] ?? '';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $stocks = $_POST['stock'] ?? [];

    // Ana ürünü 'products' tablosunda güncelle
    $stmt_product = $conn->prepare("UPDATE products SET name=?, description=?, price=?, is_featured=?, category=? WHERE id=?");
    $stmt_product->bind_param("ssdisi", $name, $description, $price, $is_featured, $category, $product_id);
    
    if ($stmt_product->execute()) {
        // Ürüne ait eski beden/stok bilgilerini sil (temiz bir başlangıç için)
        $conn->query("DELETE FROM product_variants WHERE product_id = $product_id");

        // Yeni beden/stok bilgilerini ekle
        $stmt_variant = $conn->prepare("INSERT INTO product_variants (product_id, size, stock) VALUES (?, ?, ?)");
        foreach ($stocks as $size => $stock_quantity) {
            $stock_quantity = intval($stock_quantity);
            if ($stock_quantity >= 0) {
                $stmt_variant->bind_param("isi", $product_id, $size, $stock_quantity);
                $stmt_variant->execute();
            }
        }
        
        // Resim güncelleme mantığı (bu bölümü daha sonra ekleyeceğiz, şimdilik atlıyoruz)
        
        header("Location: manage_products.php?status=updated");
        exit();
    } else {
        $message = "Ürün güncellenirken bir hata oluştu: " . $stmt_product->error;
    }
}

// 3. Formu doldurmak için mevcut ürün verilerini ve bedenlerini çek
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header("Location: manage_products.php");
    exit();
}
$product = $result->fetch_assoc();

// Ürüne ait beden/stok bilgilerini çek
$variants_result = $conn->query("SELECT * FROM product_variants WHERE product_id = $product_id");
$variants = [];
while ($variant = $variants_result->fetch_assoc()) {
    $variants[$variant['size']] = $variant['stock'];
}
?>

<div class="form-container admin-form">
    <?php if ($message): ?><p class="message error"><?php echo $message; ?></p><?php endif; ?>

    <form action="edit_product.php?id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Ürün Adı</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Açıklama</label>
            <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="price">Fiyat (TL)</label>
            <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($product['price']); ?>" required>
        </div>
        
        <fieldset class="form-group-fieldset">
            <legend>Beden ve Stok Adetleri</legend>
            <div class="size-stock-grid">
                <div class="form-group">
                    <label for="stock_s">S Beden</label>
                    <input type="number" id="stock_s" name="stock[S]" min="0" value="<?php echo $variants['S'] ?? 0; ?>">
                </div>
                <div class="form-group">
                    <label for="stock_m">M Beden</label>
                    <input type="number" id="stock_m" name="stock[M]" min="0" value="<?php echo $variants['M'] ?? 0; ?>">
                </div>
                <div class="form-group">
                    <label for="stock_l">L Beden</label>
                    <input type="number" id="stock_l" name="stock[L]" min="0" value="<?php echo $variants['L'] ?? 0; ?>">
                </div>
                <div class="form-group">
                    <label for="stock_xl">XL Beden</label>
                    <input type="number" id="stock_xl" name="stock[XL]" min="0" value="<?php echo $variants['XL'] ?? 0; ?>">
                </div>
            </div>
        </fieldset>

        <div class="form-group">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                <option value="ust" <?php if($product['category'] == 'ust') echo 'selected'; ?>>Üst Giyim</option>
                <option value="alt" <?php if($product['category'] == 'alt') echo 'selected'; ?>>Alt Giyim</option>
            </select>
        </div>
        <div class="form-group checkbox">
            <input type="checkbox" id="is_featured" name="is_featured" value="1" <?php if(isset($product['is_featured']) && $product['is_featured'] == 1) echo 'checked'; ?>>
            <label for="is_featured">Bu ürünü ana sayfada öne çıkar</label>
        </div>

        <div class="form-group">
            <button type="submit" class="btn">Değişiklikleri Kaydet</button>
        </div>
    </form>
</div>

<?php include 'admin_footer.php'; ?>