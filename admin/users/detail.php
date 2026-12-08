<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/admin_users.php';
requireAdmin();

$id = hkAdminUserValidId($_GET['id'] ?? null);
if (!$id) {
    http_response_code(404);
    $page_title = 'Pembelajar Tidak Ditemukan';
    include '../../includes/header.php';
    echo '<div class="max-w-4xl mx-auto glass rounded-xl p-6 text-red-600">ID pembelajar tidak valid. <a class="underline" href="index.php">Kembali</a></div>';
    include '../../includes/footer.php';
    exit;
}
$stmt = $db->prepare("SELECT id, username, email, avatar, xp, level, streak, last_login, created_at FROM users WHERE id = ? AND role = 'user' LIMIT 1");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    http_response_code(404);
    $page_title = 'Pembelajar Tidak Ditemukan';
    include '../../includes/header.php';
    echo '<div class="max-w-4xl mx-auto glass rounded-xl p-6 text-red-600">Akun pembelajar tidak ditemukan. <a class="underline" href="index.php">Kembali</a></div>';
    include '../../includes/footer.php';
    exit;
}

$historyCounts = hkAdminUserHistoryCounts($db, $id);
$progressStmt = $db->prepare("SELECT m.title, m.chapter_number, p.status, p.completed_at
    FROM user_progress p JOIN materials m ON m.id=p.material_id
    WHERE p.user_id=? ORDER BY (p.status='completed') DESC, m.chapter_number ASC, m.id ASC LIMIT 15");
$progressStmt->execute([$id]);
$progress = $progressStmt->fetchAll(PDO::FETCH_ASSOC);
$quizStmt = $db->prepare("SELECT q.title, r.score, r.is_passed, r.completed_at, q.passing_score
    FROM user_quiz_results r JOIN quizzes q ON q.id=r.quiz_id
    WHERE r.user_id=? ORDER BY r.completed_at DESC, r.id DESC LIMIT 10");
$quizStmt->execute([$id]);
$results = $quizStmt->fetchAll(PDO::FETCH_ASSOC);
$badgeStmt = $db->prepare("SELECT b.name, ub.earned_at FROM user_badges ub JOIN badges b ON b.id=ub.badge_id
    WHERE ub.user_id=? ORDER BY ub.earned_at DESC, ub.id DESC LIMIT 10");
$badgeStmt->execute([$id]);
$badges = $badgeStmt->fetchAll(PDO::FETCH_ASSOC);
$quizSummaryStmt = $db->prepare('SELECT COUNT(*) AS attempts, MAX(score) AS best_score, SUM(CASE WHEN is_passed=1 THEN 1 ELSE 0 END) AS passed_attempts FROM user_quiz_results WHERE user_id=?');
$quizSummaryStmt->execute([$id]);
$quizSummary = $quizSummaryStmt->fetch(PDO::FETCH_ASSOC);
$avatar = APP_URL . '/assets/images/avatars/' . rawurlencode(basename((string)($user['avatar'] ?: 'default.png')));
$page_title = 'Detail Pembelajar';
include '../../includes/header.php';
?>
<div class="max-w-6xl mx-auto space-y-6">
  <div class="flex flex-wrap justify-between items-center gap-3">
    <div><h2 class="text-2xl font-extrabold text-gray-800 dark:text-white">Detail Pembelajar</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Informasi akun dan catatan pembelajaran (hanya baca).</p></div>
    <a href="index.php" class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 font-bold hover:bg-sakura-50 dark:hover:bg-gray-800"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
  </div>
  <section class="glass rounded-2xl p-5 md:p-6">
    <div class="flex flex-wrap gap-4 items-center">
      <img src="<?= hkAdminUserEscape($avatar) ?>" alt="" class="w-16 h-16 rounded-full object-cover border-2 border-sakura-200">
      <div class="flex-1 min-w-0"><h3 class="text-xl font-black text-gray-800 dark:text-white break-words"><?= hkAdminUserEscape($user['username']) ?></h3><p class="text-sm text-gray-500 dark:text-gray-400 break-all"><?= hkAdminUserEscape($user['email']) ?></p><p class="text-xs text-gray-500 mt-1">Bergabung <?= hkAdminUserEscape(date('d M Y',strtotime($user['created_at']))) ?> · Login terakhir <?= $user['last_login'] ? hkAdminUserEscape(date('d M Y H:i',strtotime($user['last_login']))) : '—' ?></p></div>
      <span class="px-3 py-1 bg-sakura-50 dark:bg-sakura-500/20 text-sakura-600 dark:text-sakura-300 rounded-full text-xs font-bold">Akun Pembelajar</span>
    </div>
  </section>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    <?php $cards = [
      ['Level / XP', (int)$user['level'] . ' / ' . number_format((int)$user['xp'], 0, ',', '.'), 'fas fa-star'],
      ['Materi Selesai', 0, 'fas fa-book-open'],
      ['Percobaan Kuis', (int)$quizSummary['attempts'], 'fas fa-clipboard-check'],
      ['Badge Diperoleh', (int)$historyCounts['user_badges'], 'fas fa-medal'],
    ];
    // Materi selesai dihitung terpisah dari seluruh baris progres (started maupun completed).
    $completedStmt = $db->prepare("SELECT COUNT(DISTINCT material_id) FROM user_progress WHERE user_id=? AND status='completed'");
    $completedStmt->execute([$id]);
    $cards[1][1] = (int)$completedStmt->fetchColumn();
    foreach ($cards as $card): ?>
      <div class="glass rounded-2xl border-l-4 border-sakura-300 p-4"><i class="<?= $card[2] ?> text-sakura-500 mb-2"></i><p class="text-2xl font-black text-gray-800 dark:text-white"><?= hkAdminUserEscape($card[1]) ?></p><p class="text-xs text-gray-500 dark:text-gray-400 font-bold mt-1"><?= hkAdminUserEscape($card[0]) ?></p></div>
    <?php endforeach; ?>
  </div>
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <section class="glass rounded-2xl overflow-hidden">
      <header class="p-5 border-b border-gray-100 dark:border-gray-700"><h3 class="font-extrabold text-gray-800 dark:text-white">Progres Materi</h3><p class="text-xs text-gray-500">Maksimal 15 catatan; termasuk yang belum selesai.</p></header>
      <div class="divide-y divide-gray-100 dark:divide-gray-700">
        <?php foreach ($progress as $p): ?>
          <div class="p-4 flex items-center gap-3 justify-between"><div class="min-w-0"><p class="text-sm font-bold text-gray-800 dark:text-white break-words"><?= hkAdminUserEscape($p['title']) ?></p><?php if ($p['completed_at']): ?><p class="text-xs text-gray-500"><?= hkAdminUserEscape(date('d M Y H:i',strtotime($p['completed_at']))) ?></p><?php endif; ?></div><span class="shrink-0 text-xs font-extrabold px-2.5 py-1 rounded-full <?= $p['status']==='completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' ?>"><?= $p['status'] === 'completed' ? 'Selesai' : 'Dimulai' ?></span></div>
        <?php endforeach; ?>
        <?php if (!$progress): ?><p class="p-5 text-gray-500 text-sm">Belum ada aktivitas materi.</p><?php endif; ?>
      </div>
    </section>
    <section class="glass rounded-2xl overflow-hidden">
      <header class="p-5 border-b border-gray-100 dark:border-gray-700"><h3 class="font-extrabold text-gray-800 dark:text-white">Riwayat Kuis</h3><p class="text-xs text-gray-500"><?= (int)$quizSummary['passed_attempts'] ?> percobaan lulus · Nilai terbaik: <?= $quizSummary['best_score'] === null ? '—' : (int)$quizSummary['best_score'] ?> · Maks. 10 percobaan terbaru</p></header>
      <div class="divide-y divide-gray-100 dark:divide-gray-700">
        <?php foreach ($results as $r): ?>
          <div class="p-4 flex justify-between items-center gap-4"><div class="min-w-0"><p class="text-sm font-bold text-gray-800 dark:text-white break-words"><?= hkAdminUserEscape($r['title']) ?></p><p class="text-xs text-gray-500"><?= hkAdminUserEscape(date('d M Y H:i',strtotime($r['completed_at']))) ?> · Batas lulus <?= (int)$r['passing_score'] ?></p></div><div class="text-right shrink-0"><p class="text-lg font-extrabold <?= $r['is_passed'] ? 'text-green-600' : 'text-red-500' ?>"><?= (int)$r['score'] ?></p><p class="text-xs text-gray-500"><?= $r['is_passed'] ? 'Lulus' : 'Belum lulus' ?></p></div></div>
        <?php endforeach; ?>
        <?php if (!$results): ?><p class="p-5 text-gray-500 text-sm">Belum ada percobaan kuis.</p><?php endif; ?>
      </div>
    </section>
  </div>
  <section class="glass rounded-2xl p-5">
    <h3 class="font-extrabold text-gray-800 dark:text-white mb-3">Badge dan Aktivitas Forum</h3>
    <div class="flex flex-wrap gap-2 mb-4">
      <?php foreach ($badges as $b): ?><span class="text-xs font-bold px-3 py-1.5 rounded-full bg-yellow-100 text-yellow-800"><i class="fas fa-medal mr-1"></i><?= hkAdminUserEscape($b['name']) ?></span><?php endforeach; ?>
      <?php if (!$badges): ?><span class="text-sm text-gray-500">Belum memperoleh badge.</span><?php endif; ?>
    </div>
    <p class="text-sm text-gray-600 dark:text-gray-300">Topik forum: <strong><?= (int)$historyCounts['forums'] ?></strong> · Komentar: <strong><?= (int)$historyCounts['forum_comments'] ?></strong> · Streak tercatat: <strong><?= (int)$user['streak'] ?></strong></p>
  </section>
  <?php if (hkAdminUserHasHistory($historyCounts)): ?>
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900 text-sm"><i class="fas fa-shield-alt mr-2"></i>Akun ini memiliki riwayat pembelajaran atau forum. Fitur hapus dibatasi demi menjaga data yang sudah tercatat.</div>
  <?php else: ?>
    <form action="delete.php" method="post" class="rounded-xl border border-red-200 bg-red-50 p-4 flex flex-wrap items-center justify-between gap-3" onsubmit="return confirm('Yakin menghapus akun kosong ini secara permanen?');">
      <p class="text-sm text-red-700">Akun ini belum memiliki riwayat. Penghapusan bersifat permanen.</p>
      <input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="csrf_token" value="<?= hkAdminUserEscape(hkAdminUserCsrfToken()) ?>"><input type="hidden" name="confirm_delete" value="YES">
      <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700"><i class="fas fa-trash-alt mr-2"></i>Hapus Akun</button>
    </form>
  <?php endif; ?>
</div>
<?php include '../../includes/footer.php'; ?>
