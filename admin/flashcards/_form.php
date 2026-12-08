<?php
/** Template formulir bersama untuk create.php dan edit.php. */
if (!isset($availableMaterials, $flashcard)) { http_response_code(403); exit; }
$isEdit = !empty($flashcard['id']);
$card = $flashcard ?? [];
$get = static fn(string $key): string => hkFlashcardEscape($card[$key] ?? '');
$selectedCategory=(string)($card['category']??'');
$existingImage=!empty($card['image_path']);
$categoryNames=['hiragana'=>'Hiragana','katakana'=>'Katakana','kanji'=>'Kanji','vocabulary'=>'Kosakata / Bunpou'];
?>
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white"><?= $isEdit?'Edit Flashcard':'Tambah Flashcard' ?></h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Isi kartu belajar serta atribusi ilustrasi jika memakai gambar.</p>
        </div>
        <a href="index.php" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 font-semibold text-sm"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
    </div>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl" role="alert"><?= hkFlashcardEscape($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <form action="<?= $isEdit?'update.php':'store.php' ?>" method="POST" enctype="multipart/form-data" class="space-y-6" id="hk-flashcard-form">
        <input type="hidden" name="csrf_token" value="<?= hkFlashcardEscape(hirakaseiCsrfToken()) ?>">
        <?php if($isEdit): ?><input type="hidden" name="id" value="<?= (int)$card['id'] ?>"><?php endif; ?>
        <section class="glass p-6 sm:p-7 rounded-2xl space-y-5">
            <h3 class="font-bold text-gray-800 dark:text-white text-lg"><i class="fas fa-layer-group text-sakura-500 mr-2"></i> Informasi Kartu</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="hk-category" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select id="hk-category" name="category" required class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="">— Pilih kategori —</option>
                        <?php foreach($categoryNames as $value=>$label): ?>
                            <option value="<?= hkFlashcardEscape($value) ?>" <?= $selectedCategory===$value?'selected':'' ?>><?= hkFlashcardEscape($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="hk-material" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Materi Terkait (opsional)</label>
                    <select id="hk-material" name="material_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        <option value="">— Tanpa materi khusus —</option>
                        <?php foreach($availableMaterials as $m): ?>
                            <option value="<?= (int)$m['id'] ?>" <?= (int)($card['material_id']??0)===(int)$m['id']?'selected':'' ?>><?= hkFlashcardEscape((!empty($m['chapter_number'])?'Bab '.str_pad((string)$m['chapter_number'],2,'0',STR_PAD_LEFT).' — ':'').$m['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="hk-character" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Karakter / Kosakata Jepang <span class="text-red-500">*</span></label>
                    <input id="hk-character" type="text" name="character_text" value="<?= $get('character_text') ?>" required maxlength="50" placeholder="contoh: せんせい" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-lg font-bold">
                </div>
                <div>
                    <label for="hk-romaji" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Romaji <span class="text-red-500">*</span></label>
                    <input id="hk-romaji" type="text" name="romaji" value="<?= $get('romaji') ?>" required maxlength="50" placeholder="contoh: sensei" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
            </div>
            <div>
                <label for="hk-meaning" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Arti (opsional)</label>
                <input id="hk-meaning" type="text" name="meaning" value="<?= $get('meaning') ?>" maxlength="255" placeholder="contoh: Guru / dosen" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
            </div>
        </section>

        <section class="glass p-6 sm:p-7 rounded-2xl space-y-4">
            <h3 class="font-bold text-gray-800 dark:text-white text-lg"><i class="fas fa-comment-dots text-sakura-500 mr-2"></i> Contoh Penggunaan (opsional)</h3>
            <div class="space-y-3">
                <div>
                    <label for="hk-example" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Contoh kata / kalimat Jepang</label>
                    <input id="hk-example" type="text" name="example_word" maxlength="255" value="<?= $get('example_word') ?>" placeholder="リアさんは せんせいです。" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label for="hk-example-romaji" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Romaji contoh</label>
                    <input id="hk-example-romaji" type="text" name="example_romaji" maxlength="255" value="<?= $get('example_romaji') ?>" placeholder="Lia-san wa sensei desu." class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label for="hk-example-meaning" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Arti contoh</label>
                    <input id="hk-example-meaning" type="text" name="example_meaning" maxlength="255" value="<?= $get('example_meaning') ?>" placeholder="Lia adalah seorang guru." class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
            </div>
        </section>

        <section class="glass p-6 sm:p-7 rounded-2xl space-y-4">
            <h3 class="font-bold text-gray-800 dark:text-white text-lg"><i class="fas fa-image text-sakura-500 mr-2"></i> Ilustrasi dan Kredit Sumber</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Cantumkan sumber yang benar. Kredit tidak menggantikan kewajiban memperoleh izin/lisensi penggunaan gambar.</p>
            <?php if($existingImage): ?>
                <div class="flex flex-wrap items-start gap-4 p-4 border border-gray-200 dark:border-gray-700 rounded-xl">
                    <img src="<?= hkFlashcardEscape(APP_URL.'/assets/images/flashcards/'.rawurlencode(basename($card['image_path']))) ?>" alt="Ilustrasi saat ini" class="w-28 h-24 object-contain bg-sakura-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex-1 min-w-[180px] text-sm">
                        <p class="font-semibold text-gray-800 dark:text-white">Gambar tersimpan</p>
                        <?php if(empty($card['image_credit'])): ?><p class="text-amber-600 text-xs mt-1">Sumber belum dicantumkan. Tambahkan kredit sebelum menyimpan perubahan.</p><?php else: ?><p class="text-gray-500 text-xs mt-1">Sumber: <?= $get('image_credit') ?></p><?php endif; ?>
                        <label class="inline-flex items-center gap-2 mt-3 text-red-600 text-xs cursor-pointer"><input type="checkbox" id="hk-remove-image" name="remove_image" value="1" class="rounded border-gray-300"> Hapus ilustrasi saat ini</label>
                    </div>
                </div>
            <?php endif; ?>
            <div>
                <label for="hk-image" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2"><?= $existingImage?'Ganti ilustrasi (opsional)':'Unggah ilustrasi (opsional)' ?></label>
                <input id="hk-image" type="file" name="flashcard_image" accept="image/jpeg,image/png,image/webp,image/gif" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-sakura-50 file:text-sakura-600 file:font-bold hover:file:bg-sakura-100">
                <p class="text-xs text-gray-500 mt-2">JPG, PNG, GIF, atau WEBP; maksimal 2 MB.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="hk-credit" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kredit / pemilik ilustrasi <span class="text-sakura-500">(wajib jika ada gambar)</span></label>
                    <input id="hk-credit" name="image_credit" type="text" maxlength="160" value="<?= $get('image_credit') ?>" placeholder="Contoh: Nama ilustrator / sumber resmi" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label for="hk-source" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">URL sumber asli (opsional)</label>
                    <input id="hk-source" name="image_source_url" type="url" maxlength="500" value="<?= $get('image_source_url') ?>" placeholder="https://contoh.com/sumber-gambar" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                </div>
            </div>
            <p id="hk-credit-hint" class="text-xs text-gray-500 dark:text-gray-400">Kredit akan tampil tepat di bawah gambar pada halaman pembelajar.</p>
        </section>
        <div class="flex flex-wrap gap-3 justify-end">
            <a href="index.php" class="px-5 py-3 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-700 dark:text-gray-200 font-semibold">Batal</a>
            <button type="submit" class="px-6 py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl shadow-sm"><i class="fas fa-save mr-1"></i> <?= $isEdit?'Simpan Perubahan':'Simpan Flashcard' ?></button>
        </div>
    </form>
</div>
<script>
(function(){
    var imageInput=document.getElementById('hk-image');
    var creditInput=document.getElementById('hk-credit');
    var removeInput=document.getElementById('hk-remove-image');
    var hasExisting=<?= $existingImage?'true':'false' ?>;
    function syncCredit(){
        var newImage=imageInput && imageInput.files && imageInput.files.length>0;
        var retained=hasExisting && !(removeInput && removeInput.checked);
        creditInput.required=!!(newImage || retained);
    }
    if(imageInput) imageInput.addEventListener('change',syncCredit);
    if(removeInput) removeInput.addEventListener('change',syncCredit);
    syncCredit();
})();
</script>
