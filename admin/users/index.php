<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/admin_users.php';
requireAdmin();

$search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$search = function_exists('mb_substr') ? mb_substr($search, 0, 100, 'UTF-8') : substr($search, 0, 100);
$page = hkAdminUserValidId($_GET['page'] ?? 1) ?: 1;
$perPage = 15;
$searchTerm = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search) . '%';
$where = " WHERE role = 'user' ";
$params = [];
if ($search !== '') {
    $where .= " AND (username LIKE :search_name ESCAPE '!' OR email LIKE :search_email ESCAPE '!') ";
    $params = ['search_name' => $searchTerm, 'search_email' => $searchTerm];
}
$countStmt = $db->prepare('SELECT COUNT(*) FROM users ' . $where);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$stmt = $db->prepare('SELECT id, username, email, avatar, xp, level, created_at FROM users ' . $where . ' ORDER BY created_at DESC, id DESC LIMIT :lim OFFSET :off');
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$learners = $stmt->fetchAll(PDO::FETCH_ASSOC);
$csrf = hkAdminUserCsrfToken();
$qs = static function (int $targetPage) use ($search): string {
    return http_build_query(array_filter(['q' => $search, 'page' => $targetPage], static function ($value) { return $value !== ''; }));
};
$page_title = 'Kelola Pengguna';
include '../../includes/header.php';
?>
<div class="max-w-7xl mx-auto space-y-6">
  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
    <div>
      <h2 class="text-2xl font-extrabold text-gray-800 dark:text-white">Daftar Pembelajar</h2>
      <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Lihat aktivitas akun belajar dan kelola akun tanpa mengubah data pencapaiannya.</p>
    </div>
    <span class="text-xs font-bold px-3 py-2 rounded-xl bg-sakura-50 dark:bg-sakura-500/20 text-sakura-600 dark:text-sakura-300"><?= number_format($total, 0, ',', '.') ?> pembelajar</span>
  </div>
  <?php foreach (['success' => 'green', 'error' => 'red'] as $kind => $color): ?>
    <?php if (!empty($_SESSION[$kind])): ?>
      <div role="alert" class="rounded-xl border px-4 py-3 text-sm <?= $kind === 'success' ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800' ?>"><?= hkAdminUserEscape($_SESSION[$kind]) ?></div>
      <?php unset($_SESSION[$kind]); ?>
    <?php endif; ?>
  <?php endforeach; ?>
  <form method="get" action="index.php" class="glass rounded-2xl p-4 flex flex-col sm:flex-row gap-3 sm:items-center" role="search">
    <label for="search-learner" class="font-bold text-sm text-gray-700 dark:text-gray-200 shrink-0"><i class="fas fa-search text-sakura-500 mr-2"></i>Cari pembelajar</label>
    <input id="search-learner" name="q" value="<?= hkAdminUserEscape($search) ?>" placeholder="Username atau email" maxlength="100" class="flex-1 min-w-0 px-4 py-2.5 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-sakura-300">
    <div class="flex gap-2">
      <button type="submit" class="px-5 py-2.5 rounded-xl bg-sakura-500 hover:bg-sakura-600 text-white font-bold">Cari</button>
      <a href="index.php" class="px-5 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-200 font-bold">Reset</a>
    </div>
  </form>

  <div class="glass rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[700px] text-left border-collapse">
        <thead class="bg-gray-50/70 dark:bg-gray-800/50 text-xs uppercase text-gray-500 dark:text-gray-400 tracking-wide">
          <tr><th class="p-4">Profil Pembelajar</th><th class="p-4 text-center">Level / XP</th><th class="p-4 text-center">Tanggal Bergabung</th><th class="p-4 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
        <?php foreach ($learners as $u): ?>
          <?php
            $avatarFile = basename((string)($u['avatar'] ?: 'default.png'));
            $avatarPath = APP_URL . '/assets/images/avatars/' . rawurlencode($avatarFile);
          ?>
          <tr class="hover:bg-sakura-50/40 dark:hover:bg-gray-800/40 transition">
            <td class="p-4"><div class="flex items-center gap-3">
              <img src="<?= hkAdminUserEscape($avatarPath) ?>" alt="" class="w-10 h-10 rounded-full object-cover border border-gray-200 shrink-0">
              <div class="min-w-0"><a href="detail.php?id=<?= (int)$u['id'] ?>" class="font-extrabold text-gray-800 dark:text-white hover:text-sakura-500"><?= hkAdminUserEscape($u['username']) ?></a><p class="text-xs text-gray-500 break-all"><?= hkAdminUserEscape($u['email']) ?></p></div>
            </div></td>
            <td class="p-4 text-center"><span class="inline-block px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 font-extrabold text-xs">Level <?= (int)$u['level'] ?></span><p class="text-xs text-gray-500 mt-1"><?= number_format((int)$u['xp'], 0, ',', '.') ?> XP</p></td>
            <td class="p-4 text-center text-sm text-gray-600 dark:text-gray-300"><?= hkAdminUserEscape(date('d M Y', strtotime((string)$u['created_at']))) ?></td>
            <td class="p-4 text-right"><div class="inline-flex items-center justify-end gap-2">
              <a href="detail.php?id=<?= (int)$u['id'] ?>" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-blue-600 hover:bg-blue-50 dark:hover:bg-gray-800 text-sm font-bold" title="Lihat detail"><i class="fas fa-eye"></i><span>Detail</span></a>
              <form method="post" action="delete.php" onsubmit="return confirm('Hapus akun ini? Penghapusan hanya berhasil jika akun belum memiliki riwayat pembelajaran atau forum. Tindakan ini tidak dapat dibatalkan.');" class="inline">
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= hkAdminUserEscape($csrf) ?>">
                <input type="hidden" name="confirm_delete" value="YES">
                <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-gray-800 text-sm font-bold" title="Hapus akun kosong"><i class="fas fa-trash-alt"></i><span>Hapus</span></button>
              </form>
            </div></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$learners): ?><tr><td colspan="4" class="p-10 text-center text-sm text-gray-500">Tidak ditemukan pembelajar yang sesuai pencarian.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <p class="text-xs text-gray-500 dark:text-gray-400"><i class="fas fa-shield-alt text-sakura-500 mr-1"></i>Penghapusan akun dengan riwayat materi, kuis, badge, atau forum ditolak untuk melindungi data penelitian.</p>
  <?php if ($totalPages > 1): ?>
    <nav aria-label="Halaman daftar pembelajar" class="flex items-center justify-center gap-3 text-sm">
      <?php if ($page > 1): ?><a href="?<?= hkAdminUserEscape($qs($page-1)) ?>" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200">&laquo; Sebelumnya</a><?php endif; ?>
      <span class="text-gray-500">Halaman <?= $page ?> dari <?= $totalPages ?></span>
      <?php if ($page < $totalPages): ?><a href="?<?= hkAdminUserEscape($qs($page+1)) ?>" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200">Berikutnya &raquo;</a><?php endif; ?>
    </nav>
  <?php endif; ?>
</div>
<?php include '../../includes/footer.php'; ?>
