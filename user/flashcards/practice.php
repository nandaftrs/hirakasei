<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/flashcard_sources.php';
requireLogin();

$category=$_GET['category']??'hiragana';
if(!is_string($category) || !in_array($category,['hiragana','katakana','kanji','vocabulary'],true)) {
    header('Location: index.php');exit;
}
$materialId=filter_var($_GET['material_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: 0;
$materialTitle='';
if($materialId){
    $m=$db->prepare('SELECT title FROM materials WHERE id=?');
    $m->execute([$materialId]);
    $materialTitle=(string)$m->fetchColumn();
    if($materialTitle===''){header('Location: index.php');exit;}
    $stmt=$db->prepare('SELECT * FROM flashcards WHERE material_id=? ORDER BY RAND()');
    $stmt->execute([$materialId]);
} else {
    $stmt=$db->prepare('SELECT * FROM flashcards WHERE category=? ORDER BY RAND()');
    $stmt->execute([$category]);
}
$flashcards=$stmt->fetchAll(PDO::FETCH_ASSOC);
$page_title='Latihan Flashcard '.($materialTitle?:ucfirst($category));
include '../../includes/header.php';
?>
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Flashcard: <?= hkFlashcardEscape($materialTitle?:ucfirst($category)) ?></h2>
        <a href="index.php" class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-300 dark:hover:bg-gray-600 transition font-bold"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
    </div>

    <?php if(!$flashcards): ?>
        <div class="glass p-12 rounded-3xl text-center">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 dark:text-gray-200">Belum Ada Flashcard</h3>
            <p class="text-gray-500 mt-2">Administrator belum menambahkan kartu untuk materi atau kategori ini.</p>
        </div>
    <?php else: ?>
        <p class="text-sm text-center text-gray-500 dark:text-gray-400">Ketuk kartu untuk membalik. Gunakan panah untuk berpindah kartu.</p>
        <div class="relative w-full max-w-md mx-auto h-[30rem] perspective-1000" id="flashcard-container">
            <?php foreach($flashcards as $index=>$f): ?>
                <div class="flashcard absolute w-full h-full transition-all duration-500 transform-style-3d cursor-pointer shadow-lg rounded-3xl <?= $index===0?'z-10 opacity-100 translate-x-0':'z-0 opacity-0 translate-x-20' ?>"
                     data-index="<?= (int)$index ?>" role="button" tabindex="<?= $index===0?'0':'-1' ?>" aria-label="Balik kartu <?= (int)$index+1 ?>" onclick="flipCard(this,event)">
                    <div class="card-face card-front absolute w-full h-full bg-white dark:bg-gray-800 rounded-3xl flex flex-col items-center justify-center p-8 border-[6px] border-sakura-300/60 dark:border-sakura-900/50 backface-hidden">
                        <span class="<?= $f['category']==='vocabulary'?'text-5xl md:text-6xl break-words':'text-[120px]' ?> font-black text-gray-800 dark:text-white leading-tight text-center" style="overflow-wrap:anywhere"><?= hkFlashcardEscape($f['character_text']) ?></span>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-6">Ketuk untuk melihat jawaban</p>
                    </div>
                    <div class="card-face card-back absolute w-full h-full bg-white dark:bg-gray-800 rounded-3xl flex flex-col items-center border-[6px] border-sakura-400/60 dark:border-sakura-900/50 backface-hidden transform rotate-y-180 overflow-hidden">
                        <div class="w-full shrink-0 bg-sakura-50/50 dark:bg-gray-700/50">
                            <div class="w-full h-32 flex items-center justify-center">
                                <?php if(!empty($f['image_path'])): ?>
                                    <img src="<?= hkFlashcardEscape(APP_URL.'/assets/images/flashcards/'.rawurlencode(basename($f['image_path']))) ?>" alt="Ilustrasi <?= hkFlashcardEscape($f['character_text']) ?>" class="w-full h-full object-contain p-2" loading="lazy">
                                <?php else: ?>
                                    <span class="text-gray-300 dark:text-gray-600"><i class="fas fa-image text-3xl"></i></span>
                                <?php endif; ?>
                            </div>
                            <?php if(!empty($f['image_path'])): ?>
                                <div class="w-full px-3 pb-2 text-center text-gray-500 dark:text-gray-400" style="font-size:11px;line-height:1.35;min-height:25px;overflow-wrap:anywhere">
                                    <span>Sumber ilustrasi: </span>
                                    <?php if(!empty($f['image_credit'])): ?>
                                        <?php $source=hkFlashcardSafeSourceUrl($f['image_source_url']??null); ?>
                                        <?php if($source): ?>
                                            <a href="<?= hkFlashcardEscape($source) ?>" target="_blank" rel="noopener noreferrer nofollow" class="text-sakura-600 dark:text-sakura-300 underline" onclick="event.stopPropagation()" onkeydown="event.stopPropagation()" title="Buka sumber asli ilustrasi"><?= hkFlashcardEscape($f['image_credit']) ?> <i class="fas fa-external-link-alt"></i></a>
                                        <?php else: ?>
                                            <span><?= hkFlashcardEscape($f['image_credit']) ?></span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-amber-600 dark:text-amber-400">belum dicantumkan</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-h-0 w-full overflow-y-auto bg-white dark:bg-gray-800 p-5 sm:p-6" style="overscroll-behavior:contain">
                            <div class="w-full max-w-sm mx-auto text-center flex flex-col items-center justify-center gap-2 min-h-full">
                                <?php if(!empty($f['example_word'])): ?>
                                    <?php
                                    $example=hkFlashcardEscape($f['example_word']);
                                    $highlight=hkFlashcardEscape($f['character_text']);
                                    $example=$highlight!=='' ? str_replace($highlight,'<span class="text-sakura-500">'.$highlight.'</span>',$example) : $example;
                                    ?>
                                    <h3 class="hk-flashcard-jp font-black text-gray-800 dark:text-white text-center w-full"><?= $example ?></h3>
                                <?php else: ?>
                                    <h3 class="hk-flashcard-jp font-black text-gray-800 dark:text-white text-center w-full"><?= hkFlashcardEscape($f['romaji']) ?></h3>
                                <?php endif; ?>

                                <?php if(!empty($f['example_romaji'])): ?>
                                    <p class="text-sm sm:text-base text-center text-gray-600 dark:text-gray-400 italic w-full" style="overflow-wrap:anywhere"><?= hkFlashcardEscape($f['example_romaji']) ?></p>
                                <?php elseif(empty($f['example_word'])): ?>
                                    <p class="text-sm sm:text-base text-center text-gray-600 dark:text-gray-400 w-full">(<?= hkFlashcardEscape($f['character_text']) ?>)</p>
                                <?php endif; ?>

                                <?php if(!empty($f['example_meaning']) || !empty($f['meaning'])): ?>
                                    <hr class="w-4/5 border-t-2 border-dotted border-sakura-300/60 dark:border-sakura-700 my-2">
                                    <p class="text-base sm:text-lg font-bold text-center text-sakura-600 dark:text-sakura-400 w-full" style="line-height:1.55;overflow-wrap:anywhere"><?= hkFlashcardEscape($f['example_meaning']?:$f['meaning']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="flex items-center justify-center space-x-6 mt-7">
            <button type="button" onclick="prevCard()" aria-label="Kartu sebelumnya" class="w-14 h-14 rounded-full bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 shadow-md flex items-center justify-center hover:bg-sakura-50 dark:hover:bg-gray-700 transition focus:outline-none"><i class="fas fa-chevron-left text-xl"></i></button>
            <p class="font-bold text-gray-700 dark:text-gray-300" aria-live="polite"><span id="current-index">1</span> / <?= count($flashcards) ?></p>
            <button type="button" onclick="nextCard()" aria-label="Kartu berikutnya" class="w-14 h-14 rounded-full bg-sakura-500 text-white shadow-md shadow-sakura-500/30 flex items-center justify-center hover:bg-sakura-600 transition focus:outline-none"><i class="fas fa-chevron-right text-xl"></i></button>
        </div>
    <?php endif; ?>
</div>
<style>
    .perspective-1000 { perspective:1000px; }
    .transform-style-3d { transform-style:preserve-3d; }
    .backface-hidden { backface-visibility:hidden; -webkit-backface-visibility:hidden; }
    .rotate-y-180,.is-flipped { transform:rotateY(180deg); }
    .flashcard { box-shadow:0 20px 25px -5px rgba(0,0,0,.1),0 10px 10px -5px rgba(0,0,0,.04); }
    .hk-flashcard-jp { font-size:clamp(1.45rem,3.15vw,2rem);line-height:1.5;word-break:normal;overflow-wrap:anywhere; }
    .flashcard .card-back a { cursor:pointer; }
</style>
<script>
(function(){
    let currentIndex=0;
    const cards=Array.from(document.querySelectorAll('.flashcard'));
    const totalCards=cards.length;
    window.flipCard=function(card,event){
        if(event && event.target.closest('a')) return;
        card.classList.toggle('is-flipped');
    };
    function updateCards(){
        cards.forEach((card,index)=>{
            card.classList.remove('z-10','opacity-100','translate-x-0','translate-x-20','-translate-x-20','is-flipped');
            card.classList.add('z-0','opacity-0');
            card.tabIndex=index===currentIndex?0:-1;
            if(index===currentIndex){
                card.classList.add('z-10','opacity-100','translate-x-0');
                card.classList.remove('z-0','opacity-0');
            }else if(index>currentIndex){card.classList.add('translate-x-20');}
            else{card.classList.add('-translate-x-20');}
        });
        const counter=document.getElementById('current-index');
        if(counter) counter.textContent=String(currentIndex+1);
    }
    window.nextCard=function(){if(currentIndex<totalCards-1){currentIndex++;updateCards();}};
    window.prevCard=function(){if(currentIndex>0){currentIndex--;updateCards();}};
    document.addEventListener('keydown',function(e){
        if(!totalCards) return;
        if(e.target.closest('a,button,input,textarea,select')) return;
        if(e.key==='ArrowRight') nextCard();
        else if(e.key==='ArrowLeft') prevCard();
        else if((e.key===' '||e.key==='Enter') && e.target.closest('.flashcard')){
            e.preventDefault();
            cards[currentIndex].classList.toggle('is-flipped');
        }
    });
})();
</script>
<?php include '../../includes/footer.php'; ?>
