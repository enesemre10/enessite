<?php
// Veritabanı bağlantı bilgileri
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pollage_db"; // Veritabanı adının bu olduğundan emin ol

// Bağlantı oluşturma
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantı karakter setini UTF-8 olarak ayarla (Türkçe karakterler için önemli)
$conn->set_charset("utf8mb4");

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    // die() fonksiyonu programı anında durdurur ve mesajı ekrana basar.
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}
?>