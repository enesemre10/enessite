<?php
// Admin sayfaları için ayrı bir session başlatıyoruz.
session_start();
// Ana dizindeki veritabanı bağlantısını çağırıyoruz.
include '../includes/db.php';

$message = '';

// Eğer admin zaten giriş yapmışsa, onu direkt kontrol paneline yönlendir.
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = "Lütfen tüm alanları doldurun.";
    } else {
        // SQL Sorgusu: Hem e-postayı kontrol et HEM DE is_admin = 1 şartını ara!
        $stmt = $conn->prepare("SELECT id, firstname, password FROM users WHERE email = ? AND is_admin = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                // Şifre doğru! Admin session'ını ayarla.
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['firstname'];
                header("Location: index.php"); // Kontrol paneline yönlendir
                exit();
            } else {
                $message = "Hatalı e-posta veya şifre.";
            }
        } else {
            $message = "Bu bilgilere sahip bir yönetici bulunamadı.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Girişi</title>
    <link rel="stylesheet" href="../css/style.css"> 
</head>
<body>

<div class="form-container" style="margin-top: 10rem;">
    <h1>Admin Paneli Girişi</h1>

    <?php if (!empty($message)): ?>
        <p class="message error"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label for="email">E-posta</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Şifre</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn">Giriş Yap</button>
        </div>
    </form>
</div>

</body>
</html>