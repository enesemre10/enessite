<?php
// Sayfa ayarları
$active_page = 'users';
$page_title = 'Kullanıcı Yönetimi';

// Header'ı dahil et
include 'admin_header.php';

// Geri bildirim mesajları için mantık
$status_message = '';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'role_updated':
            $status_message = '<p class="message success">Kullanıcı rolü başarıyla güncellendi.</p>';
            break;
        case 'deleted':
            $status_message = '<p class="message success">Kullanıcı başarıyla silindi.</p>';
            break;
        case 'cannot_demote_self':
            $status_message = '<p class="message error">Kendi admin yetkinizi kaldıramazsınız.</p>';
            break;
        case 'cannot_delete_self':
            $status_message = '<p class="message error">Kendi hesabınızı silemezsiniz.</p>';
            break;
        case 'error':
        case 'invalid_data':
            $status_message = '<p class="message error">Bir hata oluştu veya geçersiz veri gönderildi.</p>';
            break;
    }
}

// Veritabanından admin olmayan tüm kullanıcıları çek
$users_result = $conn->query("SELECT id, firstname, lastname, email, is_admin FROM users WHERE is_admin = 0 ORDER BY id DESC");
?>

<div class="admin-table-container">
    <?php echo $status_message; // Mesajı burada göster ?>

    <h3>Tüm Müşteriler</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ad Soyad</th>
                <th>E-posta</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($users_result->num_rows > 0): ?>
                <?php while ($user = $users_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td class="actions">
                            <a href="update_user_role.php?id=<?php echo $user['id']; ?>&role=1" class="btn-small btn-promote" onclick="return confirm('Bu kullanıcıyı admin yapmak istediğinizden emin misiniz?');">Admin Yap</a>
                            <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Bu kullanıcıyı kalıcı olarak silmek istediğinizden emin misiniz?');">Sil</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Henüz kayıtlı müşteri yok.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
// Footer'ı dahil et
include 'admin_footer.php';
?>