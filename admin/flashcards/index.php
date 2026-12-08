<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/admin_learning.php';
require_once '../../functions/flashcard_sources.php';
requireAdmin();

$categories = [
    '' => 'Semua',
    'hiragana' => 'Hiragana',
    'katakana' => 'Katakana',
    'kanji' => 'Kanji',
    'vocabulary' => 'Kosakata',
];
$category = $_GET['category'] ?? '';
if (!is_string($category) || !array_key_exists($category, $categories)) $category = '';
$search = $_GET['q'] ?? '';
if (!is_string($search)) $search = '';
$search = trim($search);
if (hkFlashcardLength($search) > 120) $search = function_exists('mb_substr') ? mb_substr($search,0,120,'UTF-8') : substr($search,0,120);
$materialId = filter_var($_GET['material_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
$materials = $db->query('SELECT id,title,chapter_number FROM materials ORDER BY (chapter_number IS NULL),chapter_number ASC,title ASC')->fetchAll(PDO::FETCH_ASSOC);
if ($materialId && !in_array($materialId, array_map('intval',array_column($materials,'id')),true)) $materialId = 0;

$where = [];
$params = [];
if ($category !== '') { $where[]='f.category = ?'; $params[]=$category; }
if ($materialId) { $where[]='f.material_id = ?'; $params[]=$materialId; }
if ($search !== '') {
    $where[]='(f.character_text LIKE ? OR f.romaji LIKE ? OR f.meaning LIKE ? OR f.example_word LIKE ? OR f.image_credit LIKE ?)';
    $like='%'.$search.'%';
    array_push($params,$like,$like,$like,$like,$like);
}
$sqlWhere=$where?' WHERE '.implode(' AND ',$where):'';
$count=$db->prepare('SELECT COUNT(*) FROM flashcards f'.$sqlWhere);
$count->execute($params);
$total=(int)$count->fetchColumn();
$limit=15;
$totalPages=max(1,(int)ceil($total/$limit));
$page=max(1,min($totalPages,(int)($_GET['page']??1)));
$offset=($page-1)*$limit;
$stmt=$db->prepare('SELECT f.*,m.title AS related_material_title,m.chapter_number AS related_chapter FROM flashcards f LEFT JOIN materials m ON m.id=f.material_id'.$sqlWhere.' ORDER BY f.created_at DESC,f.id DESC LIMIT '.(int)$limit.' OFFSET '.(int)$offset);
$stmt->execute($params);
$flashcards=$stmt->fetchAll(PDO::FETCH_ASSOC);

$filterUrl=static function (array $changes=[]) use ($category,$search,$materialId): string {
    $query=['category'=>$category,'q'=>$search,'material_id'=>$materialId];
    foreach ($changes as $key=>$value) $query[$key]=$value;
    $query=array_filter($query, static function($value){return $value!=='' && $value!==0 && $value!==null;});
    return 'index.php'.($query?'?'.http_build_query($query,'','&',PHP_QUERY_RFC3986):'');
};
$page_title='Kelola Flashcard';
include '../../includes/header.php';
?>

<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row gap-4 sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Manajemen Flashcard</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola kartu pembelajaran dan sumber ilustrasinya.</p>
        </div>
        <a href="create.php" class="inline-flex items-center justify-center gap-2 bg-sakura-500 hover:bg-sakura-600 px-5 py-3 text-white font-bold rounded-xl shadow-sm transition">
            <i class="fas fa-plus"></i> Tambah Flashcard
        </a>
    </div>

    <?php foreach(['error'=>'red','success'=>'green'] as $notice=>$tone): ?>
        <?php if(isset($_SESSION[$notice])): ?>
            <div class="p-4 rounded-xl border <?= $tone==='red'?'bg-red-50 border-red-200 text-red-700':'bg-green-50 border-green-200 text-green-700' ?>" role="alert">
                <?= hkFlashcardEscape($_SESSION[$notice]) ?>
            </div>
            <?php unset($_SESSION[$notice]); ?>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="glass rounded-2xl p-5 space-y-4">
        <div class="flex flex-wrap gap-2" aria-label="Filter kategori flashcard">
            <?php foreach($categories as $value=>$label): ?>
                <a href="<?= hkFlashcardEscape($filterUrl(['category'=>$value,'page'=>1])) ?>" class="rounded-full px-3.5 py-2 text-xs font-bold transition <?= $category===$value?'bg-sakura-500 text-white':'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-200 hover:bg-sakura-50 dark:hover:bg-gray-700' ?>">
                    <?= hkFlashcardEscape($label) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <form action="index.php" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <input type="hidden" name="category" value="<?= hkFlashcardEscape($category) ?>">
            <div class="md:col-span-5">
                <label for="flashcard-search" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Cari kartu</label>
                <input id="flashcard-search" name="q" value="<?= hkFlashcardEscape($search) ?>" maxlength="120" placeholder="Karakter, romaji, arti, atau sumber..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm">
            </div>
            <div class="md:col-span-5">
                <label for="flashcard-material" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Materi terkait</label>
                <select id="flashcard-material" name="material_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm">
                    <option value="">Semua materi</option>
                    <?php foreach($materials as $m): ?>
                        <option value="<?= (int)$m['id'] ?>" <?= $materialId===(int)$m['id']?'selected':'' ?>><?= hkFlashcardEscape((!empty($m['chapter_number'])?'Bab '.str_pad((string)$m['chapter_number'],2,'0',STR_PAD_LEFT).' — ':'').$m['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="md:col-span-1 px-3 py-2.5 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl text-sm" type="submit" title="Terapkan filter"><i class="fas fa-search"></i></button>
            <a href="index.php" class="md:col-span-1 px-3 py-2.5 text-center rounded-xl border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300 text-sm" title="Reset filter"><i class="fas fa-undo"></i></a>
        </form>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <p class="text-sm text-gray-500 dark:text-gray-400">Menampilkan <?= $total ? ($offset+1) : 0 ?>–<?= min($offset+$limit,$total) ?> dari <strong><?= $total ?></strong> kartu.</p>
        <p class="text-xs text-gray-400">Geser tabel ke samping pada layar kecil.</p>
    </div>

    <div class="glass rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1080px] border-collapse text-left">
                <thead class="bg-gray-50 dark:bg-gray-800/80 text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-4 py-4 w-24">Preview</th>
                        <th scope="col" class="px-4 py-4 w-48">Karakter Jepang</th>
                        <th scope="col" class="px-4 py-4 w-48">Romaji / Arti</th>
                        <th scope="col" class="px-4 py-4 w-28">Kategori</th>
                        <th scope="col" class="px-4 py-4 w-56">Materi Terkait</th>
                        <th scope="col" class="px-4 py-4 w-40">Sumber Gambar</th>
                        <th scope="col" class="px-4 py-4 w-24 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach($flashcards as $f): ?>
                    <tr class="hover:bg-sakura-50/40 dark:hover:bg-gray-800/50 align-middle">
                        <td class="px-4 py-3">
                            <div class="h-14 w-14 rounded-xl flex items-center justify-center overflow-hidden border border-sakura-100 dark:border-gray-600 bg-sakura-50 dark:bg-gray-700">
                                <?php if(!empty($f['image_path'])): ?>
                                    <img class="w-full h-full object-contain" src="<?= hkFlashcardEscape(APP_URL.'/assets/images/flashcards/'.rawurlencode(basename($f['image_path']))) ?>" alt="Thumbnail flashcard" loading="lazy">
                                <?php else: ?>
                                    <span class="text-xl font-black text-sakura-500"><?= hkFlashcardEscape(function_exists('mb_substr')?mb_substr($f['character_text'],0,1,'UTF-8'):substr($f['character_text'],0,3)) ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-gray-800 dark:text-white text-base leading-relaxed" style="word-break:keep-all;overflow-wrap:anywhere"><?= hkFlashcardEscape($f['character_text']) ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-semibold text-gray-800 dark:text-white break-words"><?= hkFlashcardEscape($f['romaji']) ?></p>
                            <?php if(!empty($f['meaning'])): ?><p class="text-xs text-gray-500 dark:text-gray-400 mt-1 break-words"><?= hkFlashcardEscape($f['meaning']) ?></p><?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full bg-sakura-50 dark:bg-sakura-900/20 text-sakura-600 dark:text-sakura-300 text-xs font-bold px-3 py-1"><?= hkFlashcardEscape($categories[$f['category']]??$f['category']) ?></span>
                        </td>
                        <td class="px-4 py-3">
                            <?php if(!empty($f['related_material_title'])): ?>
                                <?php if($f['related_chapter']!==null): ?><span class="text-xs text-sakura-500 font-bold">Bab <?= str_pad((string)$f['related_chapter'],2,'0',STR_PAD_LEFT) ?></span><?php endif; ?>
                                <p class="text-xs text-gray-600 dark:text-gray-300 leading-5" style="display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden" title="<?= hkFlashcardEscape($f['related_material_title']) ?>"><?= hkFlashcardEscape($f['related_material_title']) ?></p>
                            <?php else: ?>
                                <span class="text-xs text-gray-400">Umum / Tidak terkait</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if(empty($f['image_path'])): ?>
                                <span class="text-xs text-gray-400">Tanpa gambar</span>
                            <?php elseif(empty($f['image_credit'])): ?>
                                <span class="text-xs text-amber-600 dark:text-amber-400"><i class="fas fa-exclamation-circle mr-1"></i>Belum dicantumkan</span>
                            <?php elseif($source=hkFlashcardSafeSourceUrl($f['image_source_url']??null)): ?>
                                <a href="<?= hkFlashcardEscape($source) ?>" target="_blank" rel="noopener noreferrer nofollow" class="text-xs font-medium text-sakura-600 hover:underline break-words" title="Buka sumber ilustrasi"><?= hkFlashcardEscape($f['image_credit']) ?> <i class="fas fa-external-link-alt text-[10px]"></i></a>
                            <?php else: ?>
                                <span class="text-xs text-gray-600 dark:text-gray-300 break-words"><?= hkFlashcardEscape($f['image_credit']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="edit.php?id=<?= (int)$f['id'] ?>" class="inline-flex w-9 h-9 items-center justify-center rounded-lg text-blue-600 hover:bg-blue-50 dark:hover:bg-gray-700" title="Edit flashcard" aria-label="Edit flashcard"><i class="fas fa-edit"></i></a>
                                <form action="delete.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus flashcard ini?');" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= hkFlashcardEscape(hirakaseiCsrfToken()) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                                    <button type="submit" class="inline-flex w-9 h-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-gray-700" title="Hapus flashcard" aria-label="Hapus flashcard"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(!$flashcards): ?>
                    <tr><td colspan="7" class="text-center p-10 text-gray-500">Tidak ada kartu yang sesuai dengan filter.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if($totalPages>1): ?>
        <nav aria-label="Navigasi halaman flashcard" class="flex flex-wrap items-center justify-center gap-2">
            <?php if($page>1): ?><a href="<?= hkFlashcardEscape($filterUrl(['page'=>$page-1])) ?>" class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-300"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
            <?php for($i=max(1,$page-2);$i<=min($totalPages,$page+2);$i++): ?>
                <a href="<?= hkFlashcardEscape($filterUrl(['page'=>$i])) ?>" <?= $i===$page?'aria-current="page"':'' ?> class="px-3 py-2 rounded-lg border text-sm font-bold <?= $i===$page?'bg-sakura-500 border-sakura-500 text-white':'border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if($page<$totalPages): ?><a href="<?= hkFlashcardEscape($filterUrl(['page'=>$page+1])) ?>" class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-300"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
        </nav>
    <?php endif; ?>
</div>
<?php include '../../includes/footer.php'; ?>
