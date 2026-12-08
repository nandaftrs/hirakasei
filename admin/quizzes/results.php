<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/reporting.php';
requireAdmin();

$filters = hkReportFilters($_GET);
[$learners, $quizzes] = hkReportOptions($db);
$total = hkReportAttemptCount($db, $filters);
$limit = 20;
$pages = max(1, (int)ceil($total / $limit));
$page = min($pages, max(1, hkReportPositiveId($_GET['page'] ?? 1) ?: 1));
$rows = hkReportAttemptRows($db, $filters, $limit, ($page - 1) * $limit)->fetchAll(PDO::FETCH_ASSOC);
$page_title = 'Hasil Kuis Pembelajar';
include '../../includes/header.php';
?>
<style>
@media print {nav,aside,.no-print,#sidebar-overlay,footer{display:none!important}body{background:#fff!important;overflow:visible!important}main{overflow:visible!important}.glass{box-shadow:none!important;border:1px solid #ddd!important}}
</style>
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-wrap gap-3 justify-between items-center">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 dark:text-white">Hasil Kuis Pembelajar</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400"><?= $total ?> percobaan sesuai filter; pengulangan kuis ditampilkan sebagai baris terpisah.</p>
        </div>
        <div class="flex gap-2 flex-wrap no-print">
            <a href="<?= hkReportEscape(APP_URL . '/admin/reports.php?' . hkReportQuery($filters)) ?>" class="px-4 py-2.5 rounded-xl border border-sakura-200 text-sakura-600 dark:text-sakura-300 font-bold hover:bg-sakura-50 dark:hover:bg-gray-800"><i class="fas fa-chart-line mr-2"></i>Laporan Lengkap</a>
            <a href="<?= hkReportEscape(APP_URL . '/admin/reports/export.php?' . hkReportQuery($filters,['type'=>'attempts'])) ?>" class="px-4 py-2.5 rounded-xl bg-sakura-500 text-white hover:bg-sakura-600 font-bold"><i class="fas fa-download mr-2"></i>CSV</a>
            <button type="button" onclick="window.print()" class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-200 font-bold"><i class="fas fa-print mr-2"></i>Cetak</button>
        </div>
    </div>
    <?php if ($filters['warnings']): ?>
    <div class="p-4 rounded-xl bg-amber-50 text-amber-900 border border-amber-200 text-sm"><?php foreach($filters['warnings'] as $w): ?><p><?= hkReportEscape($w) ?></p><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="get" action="results.php" class="glass rounded-2xl p-5 space-y-3 no-print" aria-label="Filter hasil kuis">
        <div class="font-bold text-gray-800 dark:text-white"><i class="fas fa-filter text-sakura-500 mr-2"></i>Filter Hasil Kuis</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Pembelajar
                <select name="user_id" class="mt-1 w-full p-2.5 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
                    <option value="">Semua Pembelajar</option>
                    <?php foreach($learners as $u): ?><option value="<?= (int)$u['id'] ?>" <?= (int)$u['id']===$filters['user_id']?'selected':'' ?>><?= hkReportEscape($u['username']) ?></option><?php endforeach; ?>
                </select>
            </label>
            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Kuis
                <select name="quiz_id" class="mt-1 w-full p-2.5 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
                    <option value="">Semua Kuis</option>
                    <?php foreach($quizzes as $q): ?><option value="<?= (int)$q['id'] ?>" <?= (int)$q['id']===$filters['quiz_id']?'selected':'' ?>><?= hkReportEscape($q['title']) ?></option><?php endforeach; ?>
                </select>
            </label>
            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Mulai
                <input type="date" name="from" value="<?= hkReportEscape($filters['from']) ?>" class="mt-1 w-full p-2.5 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
            </label>
            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Sampai
                <input type="date" name="to" value="<?= hkReportEscape($filters['to']) ?>" class="mt-1 w-full p-2.5 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
            </label>
            <label class="text-sm font-semibold text-gray-600 dark:text-gray-300">Status
                <select name="status" class="mt-1 w-full p-2.5 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
                    <option value="all" <?= $filters['status']==='all'?'selected':'' ?>>Semua Status</option>
                    <option value="passed" <?= $filters['status']==='passed'?'selected':'' ?>>Lulus</option>
                    <option value="failed" <?= $filters['status']==='failed'?'selected':'' ?>>Belum Lulus</option>
                </select>
            </label>
        </div>
        <div class="flex gap-2"><button type="submit" class="bg-sakura-500 text-white font-bold rounded-xl px-5 py-2.5 hover:bg-sakura-600">Terapkan</button><a href="results.php" class="border border-gray-200 dark:border-gray-600 font-bold text-gray-600 dark:text-gray-300 rounded-xl px-5 py-2.5">Reset</a></div>
    </form>
    <div class="glass rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50/70 dark:bg-gray-800/60 text-gray-500 dark:text-gray-300"><tr><th class="p-4">Waktu</th><th class="p-4">Pembelajar</th><th class="p-4">Judul Kuis</th><th class="p-4 text-center">Nilai</th><th class="p-4 text-center">Batas Lulus</th><th class="p-4 text-center">Status</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach($rows as $row): ?>
                    <tr class="hover:bg-sakura-50/50 dark:hover:bg-gray-800/50">
                        <td class="p-4 whitespace-nowrap text-gray-500"><?= hkReportEscape(date('d/m/Y H:i',strtotime($row['completed_at']))) ?></td>
                        <td class="p-4 font-bold text-gray-800 dark:text-gray-100"><?= hkReportEscape($row['username']) ?></td>
                        <td class="p-4 text-gray-600 dark:text-gray-300"><?= hkReportEscape($row['quiz_title']) ?></td>
                        <td class="p-4 text-center font-black text-gray-800 dark:text-white"><?= hkReportScore($row['score']) ?></td>
                        <td class="p-4 text-center text-gray-500"><?= (int)$row['passing_score'] ?></td>
                        <td class="p-4 text-center"><span class="px-2.5 py-1 text-xs font-bold rounded-full <?= $row['is_passed'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>"><?= $row['is_passed'] ? 'Lulus' : 'Belum Lulus' ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?><tr><td colspan="6" class="p-8 text-center text-gray-500">Belum ada percobaan yang sesuai filter.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if ($pages>1): ?>
    <div class="flex gap-2 justify-center items-center no-print">
        <?php if ($page>1): ?><a class="px-4 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-200" href="?<?= hkReportEscape(hkReportQuery($filters,['page'=>$page-1])) ?>">&laquo; Sebelumnya</a><?php endif; ?>
        <span class="text-sm text-gray-500">Halaman <?= $page ?> dari <?= $pages ?></span>
        <?php if ($page<$pages): ?><a class="px-4 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-200" href="?<?= hkReportEscape(hkReportQuery($filters,['page'=>$page+1])) ?>">Berikutnya &raquo;</a><?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php include '../../includes/footer.php'; ?>
