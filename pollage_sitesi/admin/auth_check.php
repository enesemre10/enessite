<?php
// Session'ı başlat, böylece session değişkenlerine erişebiliriz.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Güvenlik Kontrolü:
// Eğer 'admin_id' session değişkeni yoksa (yani admin giriş yapmamışsa),
// kullanıcıyı derhal login.php sayfasına geri yönlendir.
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit(); // Yönlendirmeden sonra kodun çalışmasını durdurmak çok önemlidir.
}
?>