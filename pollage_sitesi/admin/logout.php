<?php
session_start();
// Sadece admin session'larını temizle
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
// Kullanıcıyı admin giriş sayfasına yönlendir
header("Location: login.php");
exit();
?>