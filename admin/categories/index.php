<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/material_admin.php';
requireAdmin();

$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT) ?: 0;
$categories = $db->query('SELECT c.id,c.name,c.slug,c.description,
    COUNT(m.id) AS total_materials FROM categories c
    LEFT JOIN materials m ON m.category_id = c.id
    GROUP BY c.id,c.name,c.slug,c.description ORDER BY c.id ASC')->fetchAll(PDO::FETCH_ASSOC);
$edit = null;
foreach ($categories as $row) {
    if ((int)$row['id'] === $editId) $edit = $row;
}
$page_title = 'Kelola Kategori Materi';
include '../../includes/header.php';
?>
<div class="max-w-6xl mx-auto space-y-6 pb-8">
    <div class="flex justify-between items-center flex-wrap gap-3">
        <div><h1 class="text-2xl font-extrabold text-gray-800 dark:text-white">Kelola Kategori Materi</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Atur kategori tanpa menghapus materi atau progres pembelajar.</p></div>
        <a href="../materials/index.php" class="px-4 py-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 font-bold hover:bg-sakura-50"><i class="fas fa-arrow-left mr-2"></i> Kembali ke Materi</a>
    </div>
    <?php foreach (['success'=>'green', 'error'=>'red'] as $key=>$color): ?>
      <?php if (!empty($_SESSION[$key])): ?>
      <div role="alert" class="px-4 py-3 rounded-xl bg-<?= $color ?>-100 dark:bg-<?= $color ?>-900/30 text-<?= $color ?>-800 dark:text-<?= $color ?>-200"><?= hkEscape($_SESSION[$key]) ?></div>
      <?php unset($_SESSION[$key]); endif; ?>
    <?php endforeach; ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <section class="glass rounded-3xl shadow-sm p-6 lg:col-span-1 h-fit">
        <h2 class="font-extrabold text-xl text-gray-800 dark:text-white mb-4"><?= $edit ? 'Edit Kategori' : 'Tambah Kategori' ?></h2>
        <form method="post" action="<?= $edit ? 'update.php' : 'store.php' ?>" class="space-y-4">
          <input type="hidden" name="csrf_token" value="<?= hkEscape(hirakaseiCsrfToken()) ?>">
          <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
          <div><label for="category-name" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-1">Nama kategori</label>
            <input id="category-name" name="name" maxlength="100" required value="<?= hkEscape($edit['name'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="Materi Pengantar Bahasa Jepang"></div>
          <div><label for="category-slug" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-1">Slug kategori</label>
            <input id="category-slug" name="slug" maxlength="100" required value="<?= hkEscape($edit['slug'] ?? '') ?>" <?= ($edit && hkReservedCategory($edit['slug'])) ? 'readonly' : '' ?> pattern="[a-z0-9]+(-[a-z0-9]+)*" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="materi-pengantar">
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Gunakan huruf kecil, angka, dan tanda hubung. Slug khusus Hiragana/Katakana/Kanji dikunci agar navigasi lama tetap bekerja.</p></div>
          <div><label for="category-desc" class="block text-sm font-bold text-gray-700 dark:text-gray-200 mb-1">Deskripsi (opsional)</label>
            <textarea id="category-desc" name="description" rows="4" maxlength="2000" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="Ringkasan isi kategori"><?= hkEscape($edit['description'] ?? '') ?></textarea></div>
          <div class="flex flex-wrap gap-2">
            <button type="submit" class="px-5 py-3 bg-sakura-500 hover:bg-sakura-600 rounded-xl text-white font-bold"><i class="fas fa-save mr-1"></i><?= $edit ? ' Simpan Perubahan' : ' Tambahkan' ?></button>
            <?php if ($edit): ?><a href="index.php" class="px-4 py-3 bg-gray-100 dark:bg-gray-700 rounded-xl font-bold text-gray-700 dark:text-gray-200">Batal</a><?php endif; ?>
          </div>
        </form>
      </section>
      <section class="glass rounded-3xl shadow-sm overflow-hidden lg:col-span-2">
        <div class="p-5 border-b border-gray-100 dark:border-gray-700"><h2 class="text-lg font-extrabold text-gray-800 dark:text-white">Kategori Tersedia</h2><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kategori hanya dapat dihapus ketika tidak memiliki materi dan tidak termasuk kategori sistem.</p></div>
        <div class="overflow-x-auto"><table class="w-full text-left text-sm">
          <thead class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400"><tr><th class="p-4">Kategori / slug</th><th class="p-4 text-center">Materi</th><th class="p-4">Aksi</th></tr></thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <?php foreach ($categories as $cat): ?>
            <tr class="hover:bg-sakura-50/30 dark:hover:bg-gray-800/50">
              <td class="p-4"><strong class="text-gray-800 dark:text-white block"><?= hkEscape($cat['name']) ?></strong><span class="text-xs text-gray-500 dark:text-gray-400"><?= hkEscape($cat['slug']) ?></span>
                <?php if (hkReservedCategory($cat['slug'])): ?><span class="ml-1 text-xs text-purple-600 dark:text-purple-300">Sistem</span><?php endif; ?>
              </td>
              <td class="p-4 text-center"><span class="px-2 py-1 rounded-lg bg-sakura-50 text-sakura-600 dark:bg-sakura-900/30 dark:text-sakura-300 font-bold"><?= (int)$cat['total_materials'] ?></span></td>
              <td class="p-4"><div class="flex gap-2 items-center">
                <a href="?edit=<?= (int)$cat['id'] ?>" class="px-3 py-1.5 bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 rounded-lg font-bold">Edit</a>
                <?php if ((int)$cat['total_materials'] === 0 && !hkReservedCategory($cat['slug'])): ?>
                  <form action="delete.php" method="post" onsubmit="return confirm('Hapus kategori kosong ini?')">
                    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>"><input type="hidden" name="csrf_token" value="<?= hkEscape(hirakaseiCsrfToken()) ?>">
                    <button class="px-3 py-1.5 bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 rounded-lg font-bold">Hapus</button>
                  </form>
                <?php else: ?><span class="text-xs text-gray-400" title="Kategori sistem atau masih memiliki materi">Dilindungi</span><?php endif; ?>
              </div></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$categories): ?><tr><td colspan="3" class="p-8 text-center text-gray-500">Belum ada kategori.</td></tr><?php endif; ?>
          </tbody>
        </table></div>
      </section>
    </div>
    <p class="text-xs text-gray-500 dark:text-gray-400">Saran kategori: Materi Pengantar Bahasa Jepang (<code>materi-pengantar</code>), Materi Per Bab — Minna no Nihongo I (<code>minna-no-nihongo-i</code>), Tata Bahasa dan Partikel Tambahan (<code>tata-bahasa-tambahan</code>), serta Kosakata dan Percakapan Tematik (<code>kosakata-percakapan</code>).</p>
</div>
<?php include '../../includes/footer.php'; ?>
