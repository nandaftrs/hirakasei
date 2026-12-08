<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';
require_once '../../functions/csrf.php';
require_once '../../functions/quiz_rules.php';

requireLogin();

$quiz_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$quiz_id = $quiz_id ? (int) $quiz_id : 0;

if (!$quiz_id) {
    header("Location: index.php");
    exit;
}

// Fetch quiz details
$stmt = $db->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    header("Location: index.php");
    exit;
}

// Batasan percobaan (Server-side safety check)
// Batas tiga percobaan didefinisikan terpusat di quiz_rules.php.
$stmtCount = $db->prepare("SELECT COUNT(*) FROM user_quiz_results WHERE user_id = ? AND quiz_id = ?");
$stmtCount->execute([$_SESSION['user_id'], $quiz_id]);
$attempts_count = $stmtCount->fetchColumn();

if ($attempts_count >= HIRAKASEI_MAX_QUIZ_ATTEMPTS) {
    $_SESSION['error'] = "Anda telah kehabisan batas percobaan untuk kuis ini.";
    header("Location: index.php");
    exit;
}

// Fetch questions
$stmtQ = $db->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY RAND()");
$stmtQ->execute([$quiz_id]);
$questions = $stmtQ->fetchAll();

if (empty($questions)) {
    $_SESSION['error'] = "Kuis ini belum memiliki soal.";
    header("Location: index.php");
    exit;
}

// Deadline juga dicek pada proses POST supaya tidak bisa dilewati.
if (!empty($quiz['deadline']) && strtotime((string) $quiz['deadline']) < time()) {
    $_SESSION['error'] = 'Batas waktu kuis telah berakhir.';
    header('Location: index.php');
    exit;
}

$quizNonce = bin2hex(random_bytes(24));
$_SESSION['quiz_attempt_forms'][$quiz_id] = [
    'token' => $quizNonce,
    'question_ids' => array_map(static fn($q): int => (int) $q['id'], $questions),
    'fingerprint' => hirakaseiQuizFingerprint($questions),
    'created_at' => time(),
];

$page_title = $quiz['title'];
include '../../includes/header.php';
?>

<div class="max-w-4xl mx-auto space-y-8 pb-20">
    
    <div class="glass p-8 rounded-3xl relative overflow-hidden text-center">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-blue-200 rounded-full mix-blend-multiply filter blur-2xl opacity-50"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2"><?= htmlspecialchars($quiz['title']) ?></h2>
            <p class="text-gray-500 dark:text-gray-400 mb-4"><?= htmlspecialchars($quiz['description']) ?></p>
            
            <div class="flex justify-center items-center space-x-6 text-sm font-bold text-gray-700 dark:text-gray-300">
                <span><i class="fas fa-list-ol text-blue-500 mr-2"></i><?= count($questions) ?> Soal</span>
                <span><i class="fas fa-star text-yellow-500 mr-2"></i><?= $quiz['xp_reward'] ?> XP</span>
                <span><i class="fas fa-check-double text-green-500 mr-2"></i>KKM: <?= $quiz['passing_score'] ?></span>
            </div>
        </div>
    </div>

    <form action="process.php" method="POST" id="quiz-form" class="space-y-8">
        <input type="hidden" name="quiz_id" value="<?= (int) $quiz['id'] ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(hirakaseiCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="quiz_nonce" value="<?= htmlspecialchars($quizNonce, ENT_QUOTES, 'UTF-8') ?>">

        <?php foreach($questions as $index => $q): ?>
            <div class="glass p-8 rounded-3xl shadow-sm hover:shadow-md transition">
                <div class="flex items-start mb-6">
                    <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-sakura-400 to-sakura-500 text-white flex items-center justify-center font-bold text-lg mr-4 flex-shrink-0 shadow-lg shadow-pink-300/30">
                        <?= $index + 1 ?>
                    </span>
                    <div class="flex-1">
                        <p class="text-xl font-bold text-gray-800 dark:text-white pt-1">
                            <?= hirakaseiQuizSafeHtml((string) $q['question_text']) ?>
                        </p>
                        <?php if(!empty($q['image_path'])): ?>
                            <div class="mt-4 mb-2">
                                <img src="<?= APP_URL ?>/assets/images/questions/<?= htmlspecialchars($q['image_path']) ?>" alt="Soal Gambar" class="max-w-full h-auto rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 max-h-64 object-contain">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if(!isset($q['type']) || $q['type'] === 'multiple_choice'): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ml-14">
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="a" required class="peer sr-only">
                            <div class="p-4 rounded-xl border-2 border-gray-100 dark:border-gray-700 peer-checked:border-sakura-500 peer-checked:bg-sakura-50 dark:peer-checked:bg-sakura-900/20 transition group-hover:border-sakura-300">
                                <span class="font-bold text-gray-500 mr-2 group-hover:text-sakura-500 peer-checked:text-sakura-500">A.</span>
                                <span class="text-gray-700 dark:text-gray-300 peer-checked:font-semibold"><?= htmlspecialchars($q['option_a']) ?></span>
                            </div>
                        </label>

                        <label class="relative cursor-pointer group">
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="b" required class="peer sr-only">
                            <div class="p-4 rounded-xl border-2 border-gray-100 dark:border-gray-700 peer-checked:border-sakura-500 peer-checked:bg-sakura-50 dark:peer-checked:bg-sakura-900/20 transition group-hover:border-sakura-300">
                                <span class="font-bold text-gray-500 mr-2 group-hover:text-sakura-500 peer-checked:text-sakura-500">B.</span>
                                <span class="text-gray-700 dark:text-gray-300 peer-checked:font-semibold"><?= htmlspecialchars($q['option_b']) ?></span>
                            </div>
                        </label>

                        <label class="relative cursor-pointer group">
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="c" required class="peer sr-only">
                            <div class="p-4 rounded-xl border-2 border-gray-100 dark:border-gray-700 peer-checked:border-sakura-500 peer-checked:bg-sakura-50 dark:peer-checked:bg-sakura-900/20 transition group-hover:border-sakura-300">
                                <span class="font-bold text-gray-500 mr-2 group-hover:text-sakura-500 peer-checked:text-sakura-500">C.</span>
                                <span class="text-gray-700 dark:text-gray-300 peer-checked:font-semibold"><?= htmlspecialchars($q['option_c']) ?></span>
                            </div>
                        </label>

                        <label class="relative cursor-pointer group">
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="d" required class="peer sr-only">
                            <div class="p-4 rounded-xl border-2 border-gray-100 dark:border-gray-700 peer-checked:border-sakura-500 peer-checked:bg-sakura-50 dark:peer-checked:bg-sakura-900/20 transition group-hover:border-sakura-300">
                                <span class="font-bold text-gray-500 mr-2 group-hover:text-sakura-500 peer-checked:text-sakura-500">D.</span>
                                <span class="text-gray-700 dark:text-gray-300 peer-checked:font-semibold"><?= htmlspecialchars($q['option_d']) ?></span>
                            </div>
                        </label>
                    </div>
                <?php elseif (hirakaseiQuizDragMode($q) === 'ordering'):
                    $tokens = hirakaseiQuizOrderingTokens($q);
                    $tokenIndices = array_keys($tokens);
                    shuffle($tokenIndices);
                    if (count($tokenIndices)>1 && $tokenIndices === array_keys($tokens)) {
                        $tokenIndices = array_reverse($tokenIndices);
                    }
                ?>
                    <div class="ml-0 sm:ml-14 hk-ordering bg-purple-50/50 dark:bg-purple-900/10 p-4 sm:p-6 rounded-2xl border border-purple-200 dark:border-purple-800" data-question-id="<?= (int)$q['id'] ?>">
                        <p class="text-sm text-purple-700 dark:text-purple-300 font-semibold mb-4"><i class="fas fa-sort-amount-down mr-2"></i>Susun potongan kata menjadi kalimat yang tepat. Ketuk kata untuk menambahkannya; ketuk lagi untuk mengembalikan. Di komputer, kata juga bisa diseret.</p>
                        <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">Susunan jawaban</label>
                        <div class="hk-ordering-target min-h-[84px] flex flex-wrap gap-2 items-center p-3 mb-5 border-2 border-dashed border-purple-300 dark:border-purple-700 rounded-xl bg-white/80 dark:bg-gray-800/70" aria-label="Area susunan kalimat"></div>
                        <label class="block mb-2 text-sm font-bold text-gray-700 dark:text-gray-200">Kata tersedia</label>
                        <div class="hk-ordering-pool min-h-[60px] flex flex-wrap gap-2 items-center p-3 border border-purple-200 dark:border-purple-800 rounded-xl bg-white/70 dark:bg-gray-800/50" aria-label="Pilihan potongan kata">
                            <?php foreach ($tokenIndices as $tokenIndex): ?>
                                <button type="button" draggable="true" class="hk-ordering-token px-4 py-2 rounded-xl border border-pink-200 dark:border-purple-700 bg-white dark:bg-gray-700 text-gray-800 dark:text-white font-bold shadow-sm hover:border-sakura-400 hover:text-sakura-500 focus:outline-none focus:ring-2 focus:ring-sakura-400" data-token-index="<?= (int)$tokenIndex ?>"><?= htmlspecialchars($tokens[$tokenIndex], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button>
                            <?php endforeach; ?>
                        </div>
                        <div class="hk-ordering-inputs"></div>
                        <p class="hk-ordering-count mt-3 text-xs text-gray-500 dark:text-gray-400" aria-live="polite">0 / <?= count($tokens) ?> kata disusun</p>
                        <button type="button" class="hk-ordering-reset mt-3 text-sm font-bold text-sakura-500 hover:text-sakura-600"><i class="fas fa-undo mr-1"></i>Kosongkan susunan</button>
                    </div>
                <?php else:
                    // Process drag & drop pairs
                    $pairs = [];
                    if($q['option_a']) $pairs[] = explode('|', $q['option_a']);
                    if($q['option_b']) $pairs[] = explode('|', $q['option_b']);
                    if($q['option_c']) $pairs[] = explode('|', $q['option_c']);
                    if($q['option_d']) $pairs[] = explode('|', $q['option_d']);
                    
                    $left_items = [];
                    $right_items = [];
                    foreach($pairs as $p) {
                        if(count($p) == 2) {
                            $left_items[] = trim($p[0]);
                            $right_items[] = trim($p[1]);
                        }
                    }
                    // Shuffle right items for dragging
                    shuffle($right_items);
                ?>
                    <div class="ml-14 drag-drop-container bg-purple-50/50 dark:bg-purple-900/10 p-6 rounded-2xl border border-purple-100 dark:border-purple-800" data-qid="<?= $q['id'] ?>">
                        <div class="bg-purple-100 dark:bg-purple-900/40 p-4 rounded-xl mb-6 text-sm text-purple-700 dark:text-purple-300 font-medium">
                            <p class="mb-2"><i class="fas fa-mouse-pointer mr-2 w-4"></i><strong>Pengguna PC/Laptop:</strong> Tarik (<em>Drag</em>) kotak jawaban ke area yang kosong.</p>
                            <p><i class="fas fa-mobile-alt mr-2 w-4"></i><strong>Pengguna HP/Tablet:</strong> Sentuh (<em>Tap</em>) kotak jawaban sampai menyala kuning, lalu sentuh area kosong untuk meletakkannya.</p>
                        </div>
                        
                        <!-- Pool -->
                        <div class="flex flex-wrap gap-3 mb-8 p-4 bg-white dark:bg-gray-800 rounded-xl min-h-[60px] border-2 border-dashed border-gray-200 dark:border-gray-700 drop-pool transition-colors" ondragover="allowDrop(event, this)" ondragleave="dragLeave(event, this)" ondrop="drop(event, this)" onclick="handleZoneClick(this)">
                            <?php foreach($right_items as $i => $item): ?>
                                <div class="px-5 py-2 bg-purple-500 text-white font-bold rounded-lg shadow cursor-pointer draggable-item transition-all duration-200" draggable="true" ondragstart="drag(event)" ondragend="dragEnd(event)" onclick="handleItemClick(this, event)" id="drag-<?= $q['id'] ?>-<?= $i ?>" data-val="<?= htmlspecialchars($item) ?>">
                                    <?= htmlspecialchars($item) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Drop Zones -->
                        <div class="space-y-3">
                            <?php foreach($left_items as $i => $left): ?>
                                <div class="flex items-center gap-4">
                                    <div class="w-1/3 text-right font-bold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 py-3 px-4 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700">
                                        <?= htmlspecialchars($left) ?>
                                    </div>
                                    <div class="w-1/2 min-h-[50px] bg-white dark:bg-gray-800 border-2 border-dashed border-purple-300 dark:border-purple-700 rounded-lg flex items-center justify-center drop-zone transition-colors" ondragover="allowDrop(event, this)" ondragleave="dragLeave(event, this)" ondrop="drop(event, this)" onclick="handleZoneClick(this)">
                                        <!-- Dropped item goes here -->
                                    </div>
                                    <!-- Hidden input to store answer. Format: answers[qid][left] = right -->
                                    <input type="hidden" name="answers[<?= $q['id'] ?>][<?= htmlspecialchars($left) ?>]" class="hidden-answer">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="sticky bottom-6 z-20 pb-6 md:pb-0">
            <button type="submit" onclick="return prepareDragDropSubmit()" class="w-full py-4 bg-gradient-to-r from-sakura-400 to-sakura-600 text-white font-extrabold text-xl rounded-2xl shadow-xl shadow-pink-300/50 hover:scale-[1.02] transition transform">
                Kumpulkan Jawaban <i class="fas fa-paper-plane ml-2"></i>
            </button>
        </div>
    </form>
</div>

<style>
    .drag-over { background-color: #f3e8ff !important; border-color: #a855f7 !important; }
    .dark .drag-over { background-color: rgba(168, 85, 247, 0.2) !important; }
    .dragging { opacity: 0.5; }
    .item-selected {
        box-shadow: 0 0 0 4px rgba(234, 179, 8, 0.5); /* ring-yellow-400 */
        transform: scale(1.1);
        z-index: 10;
    }
</style>

<script src="<?= APP_URL ?>/assets/js/quiz-ordering.js" defer></script>
<script>
    // TAP TO DROP LOGIC (Mobile Friendly)
    let selectedItem = null;

    function handleItemClick(item, event) {
        event.stopPropagation(); // Prevent zone click from firing immediately
        if (selectedItem) {
            selectedItem.classList.remove('item-selected');
        }
        
        // If clicking the same item, just deselect
        if (selectedItem === item) {
            selectedItem = null;
            return;
        }

        selectedItem = item;
        item.classList.add('item-selected');
    }

    function handleZoneClick(zone) {
        if (!selectedItem) return;

        // Verify if drop-zone belongs to the same question container as the item
        let zoneContainer = zone.closest('.drag-drop-container');
        let itemContainer = selectedItem.closest('.drag-drop-container');
        if (zoneContainer !== itemContainer) return;

        if (zone.classList.contains('drop-zone') && zone.children.length > 0) {
            // Return existing item to pool
            let existingItem = zone.children[0];
            let pool = zone.closest('.drag-drop-container').querySelector('.drop-pool');
            pool.appendChild(existingItem);
        }

        // Move item
        zone.appendChild(selectedItem);
        
        // Deselect
        selectedItem.classList.remove('item-selected');
        selectedItem = null;
    }

    // NATIVE DRAG AND DROP LOGIC (Desktop Friendly)
    function allowDrop(ev, el) {
        ev.preventDefault();
        el.classList.add('drag-over');
    }

    function dragLeave(ev, el) {
        el.classList.remove('drag-over');
    }

    function drag(ev) {
        ev.dataTransfer.setData("text/plain", ev.target.id);
        setTimeout(() => ev.target.classList.add('dragging'), 0);
    }

    function dragEnd(ev) {
        ev.target.classList.remove('dragging');
    }

    function drop(ev, el) {
        ev.preventDefault();
        el.classList.remove('drag-over');
        
        // If drop-zone already has an item, return it to the pool
        if (el.classList.contains('drop-zone') && el.children.length > 0) {
            let existingItem = el.children[0];
            let pool = el.closest('.drag-drop-container').querySelector('.drop-pool');
            pool.appendChild(existingItem);
        }

        var data = ev.dataTransfer.getData("text/plain");
        var draggedEl = document.getElementById(data);
        if (draggedEl) {
            el.appendChild(draggedEl);
        }
    }

    function prepareDragDropSubmit() {
        let allFilled = true;
        document.querySelectorAll('.hk-ordering').forEach(container => {
            const selected=container.querySelectorAll('.hk-ordering-target .hk-ordering-token').length;
            const total=container.querySelectorAll('.hk-ordering-token').length;
            if (selected!==total) allFilled=false;
        });
        
        // Update hidden inputs
        document.querySelectorAll('.drag-drop-container').forEach(container => {
            const rows = container.querySelectorAll('.flex.items-center.gap-4');
            rows.forEach(row => {
                const dropZone = row.querySelector('.drop-zone');
                const hiddenInput = row.querySelector('.hidden-answer');
                
                if (dropZone && dropZone.children.length > 0) {
                    hiddenInput.value = dropZone.children[0].getAttribute('data-val');
                } else {
                    if(hiddenInput) hiddenInput.value = '';
                    allFilled = false;
                }
            });
        });

        // Basic validation: warn if drag and drop is not complete
        if(!allFilled) {
            return confirm("Ada soal Drag & Drop yang belum terisi lengkap! Yakin ingin mengumpulkan?");
        }
        return true;
    }

    // Confirmation before leaving page
    window.addEventListener('beforeunload', function (e) {
        if(!document.getElementById('quiz-form').submitted) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    document.getElementById('quiz-form').addEventListener('submit', function() {
        this.submitted = true;
    });
</script>

<?php include '../../includes/footer.php'; ?>
