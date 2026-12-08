<?php
require_once '../config/app.php';
require_once '../functions/auth.php';
require_once '../functions/reporting.php';
require_once '../functions/admin_charts.php';
requireAdmin();

$filters = hkReportFilters($_GET);
$materialChart = hkAdminMaterialCompletion($db, 8);
$maxMaterialCompletion = max(1, ...array_map('intval', array_column($materialChart, 'completed_learners')));
[$learners, $quizzes] = hkReportOptions($db);
$global = hkReportGeneralTotals($db);
$summary = hkReportAttemptSummary($db, $filters);
$attemptCount = hkReportAttemptCount($db, $filters);
$learnerCount = hkReportLearnerCount($db, $filters);

$attemptLimit = 15;
$learnerLimit = 10;
$attemptPages = max(1, (int)ceil($attemptCount / $attemptLimit));
$learnerPages = max(1, (int)ceil($learnerCount / $learnerLimit));
$attemptPage = min($attemptPages, max(1, hkReportPositiveId($_GET['page_attempt'] ?? 1) ?: 1));
$learnerPage = min($learnerPages, max(1, hkReportPositiveId($_GET['page_learner'] ?? 1) ?: 1));
$attempts = hkReportAttemptRows($db, $filters, $attemptLimit, ($attemptPage - 1) * $attemptLimit)->fetchAll(PDO::FETCH_ASSOC);
$learnerRows = hkReportLearnerRows($db, $filters, $learnerLimit, ($learnerPage - 1) * $learnerLimit)->fetchAll(PDO::FETCH_ASSOC);
$passed = (int)$summary['passed_attempts'];
$totalAttempts = (int)$summary['attempts'];
$passRate = $totalAttempts > 0 ? round(100 * $passed / $totalAttempts, 1) : 0;
$page_title = 'Laporan dan Monitoring Pembelajaran';
include '../includes/header.php';
?>
<style>
@media print {
    nav, aside, .no-print, #sidebar-overlay, footer { display:none!important; }
    body { background:white!important; color:#111827!important; overflow:visible!important; }
    main { overflow:visible!important; padding:0!important; }
    .glass { background:white!important; border:1px solid #e5e7eb!important; box-shadow:none!important; }
    .print-break { page-break-before:always; }
}
</style>
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 dark:text-white">Laporan &amp; Monitoring Pembelajaran</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Statistik aktivitas pembelajar berdasarkan data Hirakasei.</p>
        </div>
        <div class="no-print flex flex-wrap gap-2">
            <button type="button" onclick="window.print()" class="px-4 py-2.5 rounded-xl border border-sakura-200 text-sakura-600 dark:text-sakura-300 font-bold hover:bg-sakura-50 dark:hover:bg-gray-800 transition"><i class="fas fa-print mr-2"></i>Cetak</button>
            <a href="<?= hkReportEscape(APP_URL . '/admin/reports/export.php?' . hkReportQuery($filters, ['type' => 'attempts'])) ?>" class="px-4 py-2.5 rounded-xl bg-sakura-500 hover:bg-sakura-600 text-white font-bold transition"><i class="fas fa-download mr-2"></i>CSV Kuis</a>
            <a href="<?= hkReportEscape(APP_URL . '/admin/reports/export.php?' . hkReportQuery($filters, ['type' => 'learners'])) ?>" class="px-4 py-2.5 rounded-xl bg-lavender-500 hover:bg-purple-600 text-white font-bold transition"><i class="fas fa-file-csv mr-2"></i>CSV Pembelajar</a>
        </div>
    </div>

    <?php if ($filters['warnings']): ?>
    <div class="rounded-xl border border-amber-200 bg-amber-50 text-amber-900 text-sm px-4 py-3">
        <?php foreach ($filters['warnings'] as $warning): ?><p><?= hkReportEscape($warning) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="get" action="reports.php" class="glass rounded-2xl p-5 space-y-4 no-print" aria-label="Filter laporan">
        <div class="flex items-center gap-2 font-extrabold text-gray-800 dark:text-white"><i class="fas fa-filter text-sakura-500"></i> Filter Laporan</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3">
            <label class="block text-sm font-semibold text-gray-600 dark:text-gray-300">Pembelajar
                <select name="user_id" class="mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2.5 text-gray-800 dark:text-white">
                    <option value="">Semua Pembelajar</option>
                    <?php foreach ($learners as $u): ?>
                    <option value="<?= (int)$u['id'] ?>" <?= (int)$u['id']===$filters['user_id'] ? 'selected' : '' ?>><?= hkReportEscape($u['username']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-600 dark:text-gray-300">Kuis
                <select name="quiz_id" class="mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2.5 text-gray-800 dark:text-white">
                    <option value="">Semua Kuis</option>
                    <?php foreach ($quizzes as $q): ?>
                    <option value="<?= (int)$q['id'] ?>" <?= (int)$q['id']===$filters['quiz_id'] ? 'selected' : '' ?>><?= hkReportEscape($q['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-600 dark:text-gray-300">Mulai
                <input type="date" name="from" value="<?= hkReportEscape($filters['from']) ?>" class="mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2.5 text-gray-800 dark:text-white">
            </label>
            <label class="block text-sm font-semibold text-gray-600 dark:text-gray-300">Sampai
                <input type="date" name="to" value="<?= hkReportEscape($filters['to']) ?>" class="mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2.5 text-gray-800 dark:text-white">
            </label>
            <label class="block text-sm font-semibold text-gray-600 dark:text-gray-300">Status kuis
                <select name="status" class="mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2.5 text-gray-800 dark:text-white">
                    <option value="all" <?= $filters['status']==='all' ? 'selected' : '' ?>>Semua Status</option>
                    <option value="passed" <?= $filters['status']==='passed' ? 'selected' : '' ?>>Lulus</option>
                    <option value="failed" <?= $filters['status']==='failed' ? 'selected' : '' ?>>Belum Lulus</option>
                </select>
            </label>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-sakura-500 hover:bg-sakura-600 text-white font-bold px-5 py-2.5 transition">Terapkan Filter</button>
            <a href="reports.php" class="rounded-xl border border-gray-200 dark:border-gray-600 px-5 py-2.5 text-gray-600 dark:text-gray-300 font-bold hover:bg-gray-50 dark:hover:bg-gray-800">Reset</a>
        </div>
    </form>

    <div class="space-y-2">
        <h3 class="text-lg font-extrabold text-gray-800 dark:text-white">Ringkasan Sistem <span class="text-xs font-normal text-gray-400">(sepanjang waktu)</span></h3>
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-3">
            <?php $systemCards = [
                ['Pembelajar', $global['learners'], 'fas fa-users', 'border-sakura-400'],
                ['Materi', $global['materials'], 'fas fa-book-open', 'border-lavender-500'],
                ['Materi Selesai', $global['completed_materials'], 'fas fa-check-circle', 'border-green-400'],
                ['Kuis', $global['quizzes'], 'fas fa-clipboard-check', 'border-blue-400'],
                ['Flashcard', $global['flashcards'], 'fas fa-clone', 'border-amber-400'],
            ]; foreach ($systemCards as $card): ?>
                <div class="glass border-l-4 <?= $card[3] ?> rounded-xl p-4">
                    <i class="<?= $card[2] ?> text-sakura-500 mb-2"></i>
                    <p class="text-2xl font-black text-gray-800 dark:text-white"><?= number_format((int)$card[1],0,',','.') ?></p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-bold mt-1"><?= hkReportEscape($card[0]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Grafik materi: akumulatif seluruh waktu dan tidak mengikuti filter kuis/periode. -->
    <section class="glass rounded-2xl p-5 md:p-6 space-y-4" aria-labelledby="completion-material-heading">
        <div class="flex flex-wrap justify-between gap-2 items-center">
            <div>
                <h3 id="completion-material-heading" class="text-lg font-extrabold text-gray-800 dark:text-white">Penyelesaian Materi</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Jumlah pembelajar unik yang menyelesaikan setiap materi; maksimal delapan materi teratas.</p>
            </div>
            <span class="text-xs font-bold text-lavender-500 bg-purple-50 dark:bg-purple-900/20 px-3 py-1.5 rounded-full">Akumulatif seluruh waktu</span>
        </div>
        <?php if (!$materialChart): ?>
            <p class="text-gray-500 text-sm">Belum ada materi untuk ditampilkan.</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($materialChart as $item): ?>
                    <?php $complete = (int)$item['completed_learners']; $bar = $complete ? max(5, round($complete * 100 / $maxMaterialCompletion)) : 0; ?>
                    <div class="space-y-1.5" role="img" aria-label="<?= hkReportEscape($item['title']) ?>: <?= $complete ?> pembelajar selesai">
                        <div class="flex flex-wrap justify-between items-baseline gap-2 text-sm">
                            <span class="font-bold text-gray-700 dark:text-gray-200 break-words min-w-0"><?= hkReportEscape($item['title']) ?></span>
                            <span class="font-black text-sakura-600 dark:text-sakura-300 whitespace-nowrap"><?= $complete ?> pembelajar</span>
                        </div>
                        <div class="h-3 bg-sakura-50 dark:bg-gray-700 rounded-full overflow-hidden" aria-hidden="true"><div class="h-full bg-gradient-to-r from-lavender-500 to-sakura-400 rounded-full" style="width: <?= (int)$bar ?>%"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p class="text-xs text-gray-500 dark:text-gray-400">Sumber: user_progress dengan status completed, dikelompokkan berdasarkan material_id. Grafik tidak terpengaruh filter kuis/tanggal/status di atas.</p>
    </section>

    <div class="space-y-2">
        <h3 class="text-lg font-extrabold text-gray-800 dark:text-white">Statistik Evaluasi <span class="text-xs font-normal text-gray-400">(sesuai filter)</span></h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <?php $evaluationCards = [
                ['Percobaan', $summary['attempts']],
                ['Peserta Unik', $summary['participants']],
                ['Percobaan Lulus', $summary['passed_attempts']],
                ['Rata-rata Nilai', $summary['average_score']===null ? '—' : number_format((float)$summary['average_score'],1,',','.')],
            ]; foreach ($evaluationCards as $card): ?>
                <div class="glass rounded-xl p-4">
                    <p class="text-2xl font-black text-gray-800 dark:text-white"><?= hkReportEscape($card[1]) ?></p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-bold mt-1"><?= hkReportEscape($card[0]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="glass rounded-xl p-4 flex items-center gap-4">
            <span class="text-sm font-bold text-gray-600 dark:text-gray-300">Tingkat kelulusan per percobaan</span>
            <div class="bg-sakura-100 dark:bg-gray-700 rounded-full h-2 flex-1 overflow-hidden"><div class="bg-sakura-500 h-full" style="width: <?= $passRate ?>%"></div></div>
            <span class="font-extrabold text-sakura-600 dark:text-sakura-300"><?= number_format($passRate,1,',','.') ?>%</span>
        </div>
        <p class="text-xs text-gray-500 dark:text-gray-400">Rumus: percobaan berstatus lulus ÷ semua percobaan dalam filter × 100%. Setiap pengulangan kuis dihitung sebagai percobaan tersendiri. <?= (int)$summary['participants_passed'] ?> pembelajar unik pernah lulus dalam hasil yang difilter.</p>
    </div>

    <div class="glass rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex flex-wrap gap-2 justify-between items-center">
            <div>
                <h3 class="font-extrabold text-gray-800 dark:text-white">Ringkasan Per Pembelajar</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Progres materi, XP, dan level = sepanjang waktu; statistik kuis = sesuai filter.</p>
            </div>
            <span class="text-xs text-gray-500"><?= $learnerCount ?> pembelajar</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50/70 dark:bg-gray-800/60 text-gray-500 dark:text-gray-300">
                    <tr><th class="p-3">Pembelajar</th><th class="p-3 text-center">Materi Selesai</th><th class="p-3 text-center">Percobaan</th><th class="p-3 text-center">Lulus</th><th class="p-3 text-center">Nilai Terakhir</th><th class="p-3 text-center">Nilai Terbaik</th><th class="p-3 text-right">XP / Level</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach ($learnerRows as $row): ?>
                    <tr class="hover:bg-sakura-50/40 dark:hover:bg-gray-800/40">
                        <td class="p-3 font-bold text-gray-800 dark:text-white"><?= hkReportEscape($row['username']) ?></td>
                        <td class="p-3 text-center text-gray-600 dark:text-gray-300"><?= (int)$row['completed_materials'] ?></td>
                        <td class="p-3 text-center text-gray-600 dark:text-gray-300"><?= (int)$row['attempts'] ?></td>
                        <td class="p-3 text-center text-gray-600 dark:text-gray-300"><?= (int)$row['passed_attempts'] ?></td>
                        <td class="p-3 text-center font-bold"><?= hkReportScore($row['last_score']) ?></td>
                        <td class="p-3 text-center font-bold text-sakura-500"><?= hkReportScore($row['best_score']) ?></td>
                        <td class="p-3 text-right font-bold text-gray-800 dark:text-white"><?= (int)$row['xp'] ?> XP / <?= (int)$row['level'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$learnerRows): ?><tr><td colspan="7" class="p-8 text-center text-gray-500">Tidak ada pembelajar pada filter ini.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($learnerPages > 1): ?>
        <div class="p-4 flex justify-center gap-2 no-print">
            <?php if ($learnerPage > 1): ?><a class="px-3 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-300" href="?<?= hkReportEscape(hkReportQuery($filters,['page_learner'=>$learnerPage-1,'page_attempt'=>$attemptPage])) ?>">&laquo; Sebelumnya</a><?php endif; ?>
            <span class="px-3 py-2 text-sm text-gray-500">Hal. <?= $learnerPage ?> / <?= $learnerPages ?></span>
            <?php if ($learnerPage < $learnerPages): ?><a class="px-3 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-300" href="?<?= hkReportEscape(hkReportQuery($filters,['page_learner'=>$learnerPage+1,'page_attempt'=>$attemptPage])) ?>">Selanjutnya &raquo;</a><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="glass rounded-2xl overflow-hidden print-break">
        <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex flex-wrap justify-between gap-2 items-center">
            <h3 class="font-extrabold text-gray-800 dark:text-white">Riwayat Percobaan Kuis</h3>
            <a class="text-sm text-sakura-500 hover:underline no-print" href="quizzes/results.php?<?= hkReportEscape(hkReportQuery($filters)) ?>">Buka Hasil Kuis Pembelajar</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50/70 dark:bg-gray-800/60 text-gray-500 dark:text-gray-300"><tr><th class="p-3">Waktu</th><th class="p-3">Pembelajar</th><th class="p-3">Kuis</th><th class="p-3 text-center">Nilai</th><th class="p-3 text-center">Status</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach ($attempts as $row): ?>
                    <tr class="hover:bg-sakura-50/40 dark:hover:bg-gray-800/40">
                        <td class="p-3 text-gray-500 whitespace-nowrap"><?= hkReportEscape(date('d/m/Y H:i', strtotime($row['completed_at']))) ?></td>
                        <td class="p-3 font-bold text-gray-800 dark:text-white"><?= hkReportEscape($row['username']) ?></td>
                        <td class="p-3 text-gray-600 dark:text-gray-300"><?= hkReportEscape($row['quiz_title']) ?></td>
                        <td class="p-3 font-black text-center text-gray-800 dark:text-white"><?= hkReportScore($row['score']) ?></td>
                        <td class="p-3 text-center"><span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $row['is_passed'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>"><?= $row['is_passed'] ? 'Lulus' : 'Belum Lulus' ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$attempts): ?><tr><td colspan="5" class="p-8 text-center text-gray-500">Belum ada riwayat sesuai filter.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($attemptPages > 1): ?>
        <div class="p-4 flex justify-center gap-2 no-print">
            <?php if ($attemptPage > 1): ?><a class="px-3 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-300" href="?<?= hkReportEscape(hkReportQuery($filters,['page_attempt'=>$attemptPage-1,'page_learner'=>$learnerPage])) ?>">&laquo; Sebelumnya</a><?php endif; ?>
            <span class="px-3 py-2 text-sm text-gray-500">Hal. <?= $attemptPage ?> / <?= $attemptPages ?></span>
            <?php if ($attemptPage < $attemptPages): ?><a class="px-3 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-300" href="?<?= hkReportEscape(hkReportQuery($filters,['page_attempt'=>$attemptPage+1,'page_learner'=>$learnerPage])) ?>">Selanjutnya &raquo;</a><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    <p class="text-xs text-gray-500 dark:text-gray-400 pb-4">Catatan: laporan bersifat deskriptif berdasarkan data yang tersedia; bukan ukuran langsung penguasaan bahasa Jepang. Ekspor CSV mencakup seluruh baris yang sesuai filter, bukan hanya halaman yang sedang ditampilkan.</p>
</div>
<?php include '../includes/footer.php'; ?>
