<?php
// Her sayfanın başında oturumu başlatmamız gerekir.
// Bu dosya diğer tüm dosyaların başında include edildiği için
// session_start() fonksiyonunu buraya koymak en mantıklısıdır.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pollage Giyim</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

<header>
    <nav>
        <div class="logo">
            <a href="index.php">Pollage</a>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Ana Sayfa</a></li>
            <li><a href="products.php">Tüm Ürünler</a></li>
            <li><a href="products.php?category=ust">Üst Giyim</a></li>
            <li><a href="products.php?category=alt">Alt Giyim</a></li>
        </ul>
        <div class="nav-auth">
            <?php // PHP KODUNUN BAŞLANGICI: Kullanıcı giriş yapmış mı kontrol edelim. ?>
            
            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_name'])): ?>
                
                <?php // EĞER GİRİŞ YAPILMIŞSA: Hoş geldin mesajı ve Çıkış Yap linki gösterilir. ?>
                <span class="welcome-message">Hoş Geldin, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                <a href="logout.php" class="btn-auth">Çıkış Yap</a>
                
            <?php else: ?>
                
                <?php // EĞER GİRİŞ YAPILMAMIŞSA: Giriş Yap ve Kayıt Ol linkleri gösterilir. ?>
                <a href="login.php" class="btn-auth">Giriş Yap</a>
                <a href="register.php" class="btn-auth">Kayıt Ol</a>
                
            <?php endif; ?>
            
            <?php // PHP KODUNUN SONU ?>
        </div>
    </nav>
</header>

<main>
<?php // Bu main etiketi, her sayfanın içeriğinin header'dan sonra gelmesini sağlar.
      // footer.php'de ise bu etiketi kapatacağız. ?>