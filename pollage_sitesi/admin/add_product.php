<?php
$active_page = 'products';
$page_title = 'Yeni Ürün Ekle';
include 'admin_header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ana ürün bilgilerini al
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category = $_POST['category'] ?? '';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $stocks = $_POST['stock'] ?? [];

    // 2. Resim dosyalarını işle
    $image_front_path = '';
    $image_back_path = '';
    $upload_dir = '../images/';

    if (isset($_FILES['image_front']) && $_FILES['image_front']['error'] == 0) {
        $file_name = time() . '_' . basename($_FILES['image_front']['name']);
        if (move_uploaded_file($_FILES['image_front']['tmp_name'], $upload_dir . $file_name)) {
            $image_front_path = 'images/' . $file_name;
        }
    }
    if (isset($_FILES['image_back']) && $_FILES['image_back']['error'] == 0) {
        $file_name_back = time() . '_back_' . basename($_FILES['image_back']['name']);
        if (move_uploaded_file($_FILES['image_back']['tmp_name'], $upload_dir . $file_name_back)) {
            $image_back_path = 'images/' . $file_name_back;
        }
    }

    // 3. Veritabanına kaydetme
    if ($name && $price && $category && $image_front_path && $image_back_path) {
        
        // Ana ürünü 'products' tablosuna ekle
        $stmt_product = $conn->prepare("INSERT INTO products (name, description, price, is_featured, category, image_front, image_back) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt_product->bind_param("ssdisss", $name, $description, $price, $is_featured, $category, $image_front_path, $image_back_path);
        
        if ($stmt_product->execute()) {
            $product_id = $conn->insert_id;

            // Her bir bedeni 'product_variants' tablosuna ekle
            $stmt_variant = $conn->prepare("INSERT INTO product_variants (product_id, size, stock) VALUES (?, ?, ?)");
            foreach ($stocks as $size => $stock_quantity) {
                $stock_quantity = intval($stock_quantity);
                if ($stock_quantity >= 0 && !empty($size)) { // Bedenin boş olmadığından emin ol
                    $stmt_variant->bind_param("isi", $product_id, $size, $stock_quantity);
                    $stmt_variant->execute();
                }
            }
            
            header("Location: manage_products.php?status=success");
            exit();
        } else {
            $message = "Ana ürün kaydedilirken bir hata oluştu: " . $stmt_product->error;
        }
    } else {
        $message = "Lütfen tüm zorunlu alanları doldurun ve resimleri ekleyin.";
    }
}
?>

<div class="form-container admin-form">
    <?php if ($message): ?>
        <p class="message error"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="add_product.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Ürün Adı</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="description">Açıklama</label>
            <textarea id="description" name="description" rows="5"></textarea>
        </div>
        <div class="form-group">
            <label for="price">Fiyat (TL)</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required>
        </div>
        
        <fieldset class="form-group-fieldset">
            <legend>Beden ve Stok Adetleri</legend>
            <div class="size-stock-grid">
                <div class="form-group">
                    <label for="stock_s">S Beden</label>
                    <input type="number" id="stock_s" name="stock[S]" min="0" value="0">
                </div>
                <div class="form-group">
                    <label for="stock_m">M Beden</label>
                    <input type="number" id="stock_m" name="stock[M]" min="0" value="0">
                </div>
                <div class="form-group">
                    <label for="stock_l">L Beden</label>
                    <input type="number" id="stock_l" name="stock[L]" min="0" value="0">
                </div>
                <div class="form-group">
                    <label for="stock_xl">XL Beden</label>
                    <input type="number" id="stock_xl" name="stock[XL]" min="0" value="0">
                </div>
            </div>
        </fieldset>

        <div class="form-group">
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                <option value="">Kategori Seçin</option>
                <option value="ust">Üst Giyim</option>
                <option value="alt">Alt Giyim</option>
            </select>
        </div>
        <div class="form-group">
            <label for="image_front">Ön Resim (Zorunlu)</label>
            <input type="file" id="image_front" name="image_front" required>
        </div>
        <div class="form-group">
            <label for="image_back">Arka Resim (Zorunlu)</label>
            <input type="file" id="image_back" name="image_back" required>
        </div>
        <div class="form-group checkbox">
            <input type="checkbox" id="is_featured" name="is_featured" value="1">
            <label for="is_featured">Bu ürünü ana sayfada öne çıkar</label>
        </div>
        <div class="form-group">
            <button type="submit" class="btn">Ürünü Ekle</button>
        </div>
    </form>
</div>

<?php include 'admin_footer.php'; ?>