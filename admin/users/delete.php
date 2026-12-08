<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/admin_users.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Metode tidak diizinkan. Kembali ke halaman Kelola Pengguna.';
    exit;
}

if (!hkAdminUserCsrfValid($_POST['csrf_token'] ?? null)) {
    $_SESSION['error'] = 'Permintaan tidak valid (CSRF). Muat ulang halaman dan coba lagi.';
    header('Location: index.php');
    exit;
}
$id = hkAdminUserValidId($_POST['id'] ?? null);
if ($id === 0 || ($_POST['confirm_delete'] ?? '') !== 'YES' || $id === (int)($_SESSION['user_id'] ?? 0)) {
    $_SESSION['error'] = 'Permintaan penghapusan akun ditolak.';
    header('Location: index.php');
    exit;
}

try {
    $db->beginTransaction();
    $stmt = $db->prepare('SELECT id, role, email FROM users WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$account || $account['role'] !== 'user') {
        $db->rollBack();
        $_SESSION['error'] = 'Akun pembelajar tidak ditemukan atau tidak dapat dihapus.';
    } else {
        $history = hkAdminUserHistoryCounts($db, $id);
        if (hkAdminUserHasHistory($history)) {
            $db->rollBack();
            $_SESSION['error'] = 'Penghapusan dibatalkan. Akun masih memiliki ' . hkAdminUserHistoryLabel($history) . '. Riwayat harus dipertahankan.';
        } else {
            // Token reset sandi tidak memiliki foreign key, jadi bersihkan agar tidak tertinggal.
            $reset = $db->prepare('DELETE FROM password_resets WHERE email = ?');
            $reset->execute([$account['email']]);
            $del = $db->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
            $del->execute([$id]);
            if ($del->rowCount() !== 1) {
                throw new RuntimeException('Akun tidak berhasil dihapus.');
            }
            $db->commit();
            $_SESSION['success'] = 'Akun pembelajar tanpa riwayat berhasil dihapus.';
        }
    }
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Hirakasei: penghapusan akun pembelajar gagal: ' . $e->getMessage());
    $_SESSION['error'] = 'Penghapusan gagal. Tidak ada data pembelajaran yang dihapus.';
}
header('Location: index.php');
exit;
