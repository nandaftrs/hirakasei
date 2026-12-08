<?php
require_once '../../config/app.php';
require_once '../../functions/auth.php';

requireLogin();

$page_title = 'Belajar Hiragana';
include '../../includes/header.php';

// Hardcoded Hiragana Arrays
$seion = [
    ['char' => 'あ', 'romaji' => 'a'], ['char' => 'い', 'romaji' => 'i'], ['char' => 'う', 'romaji' => 'u'], ['char' => 'え', 'romaji' => 'e'], ['char' => 'お', 'romaji' => 'o'],
    ['char' => 'か', 'romaji' => 'ka'], ['char' => 'き', 'romaji' => 'ki'], ['char' => 'く', 'romaji' => 'ku'], ['char' => 'け', 'romaji' => 'ke'], ['char' => 'こ', 'romaji' => 'ko'],
    ['char' => 'さ', 'romaji' => 'sa'], ['char' => 'し', 'romaji' => 'shi'], ['char' => 'す', 'romaji' => 'su'], ['char' => 'せ', 'romaji' => 'se'], ['char' => 'そ', 'romaji' => 'so'],
    ['char' => 'た', 'romaji' => 'ta'], ['char' => 'ち', 'romaji' => 'chi'], ['char' => 'つ', 'romaji' => 'tsu'], ['char' => 'て', 'romaji' => 'te'], ['char' => 'と', 'romaji' => 'to'],
    ['char' => 'な', 'romaji' => 'na'], ['char' => 'に', 'romaji' => 'ni'], ['char' => 'ぬ', 'romaji' => 'nu'], ['char' => 'ね', 'romaji' => 'ne'], ['char' => 'の', 'romaji' => 'no'],
    ['char' => 'は', 'romaji' => 'ha'], ['char' => 'ひ', 'romaji' => 'hi'], ['char' => 'ふ', 'romaji' => 'fu'], ['char' => 'へ', 'romaji' => 'he'], ['char' => 'ほ', 'romaji' => 'ho'],
    ['char' => 'ま', 'romaji' => 'ma'], ['char' => 'み', 'romaji' => 'mi'], ['char' => 'む', 'romaji' => 'mu'], ['char' => 'め', 'romaji' => 'me'], ['char' => 'も', 'romaji' => 'mo'],
    ['char' => 'や', 'romaji' => 'ya'], ['char' => '', 'romaji' => ''], ['char' => 'ゆ', 'romaji' => 'yu'], ['char' => '', 'romaji' => ''], ['char' => 'よ', 'romaji' => 'yo'],
    ['char' => 'ら', 'romaji' => 'ra'], ['char' => 'り', 'romaji' => 'ri'], ['char' => 'る', 'romaji' => 'ru'], ['char' => 'れ', 'romaji' => 're'], ['char' => 'ろ', 'romaji' => 'ro'],
    ['char' => 'わ', 'romaji' => 'wa'], ['char' => '', 'romaji' => ''], ['char' => '', 'romaji' => ''], ['char' => '', 'romaji' => ''], ['char' => 'を', 'romaji' => 'wo'],
    ['char' => 'ん', 'romaji' => 'n'], ['char' => '', 'romaji' => ''], ['char' => '', 'romaji' => ''], ['char' => '', 'romaji' => ''], ['char' => '', 'romaji' => '']
];

$dakuon = [
    ['char' => 'が', 'romaji' => 'ga'], ['char' => 'ぎ', 'romaji' => 'gi'], ['char' => 'ぐ', 'romaji' => 'gu'], ['char' => 'げ', 'romaji' => 'ge'], ['char' => 'ご', 'romaji' => 'go'],
    ['char' => 'ざ', 'romaji' => 'za'], ['char' => 'じ', 'romaji' => 'ji'], ['char' => 'ず', 'romaji' => 'zu'], ['char' => 'ぜ', 'romaji' => 'ze'], ['char' => 'ぞ', 'romaji' => 'zo'],
    ['char' => 'だ', 'romaji' => 'da'], ['char' => 'ぢ', 'romaji' => 'ji'], ['char' => 'づ', 'romaji' => 'zu'], ['char' => 'で', 'romaji' => 'de'], ['char' => 'ど', 'romaji' => 'do'],
    ['char' => 'ば', 'romaji' => 'ba'], ['char' => 'び', 'romaji' => 'bi'], ['char' => 'ぶ', 'romaji' => 'bu'], ['char' => 'べ', 'romaji' => 'be'], ['char' => 'ぼ', 'romaji' => 'bo'],
    ['char' => 'ぱ', 'romaji' => 'pa'], ['char' => 'ぴ', 'romaji' => 'pi'], ['char' => 'ぷ', 'romaji' => 'pu'], ['char' => 'ぺ', 'romaji' => 'pe'], ['char' => 'ぽ', 'romaji' => 'po']
];

$yoon = [
    ['char' => 'きゃ', 'romaji' => 'kya'], ['char' => 'きゅ', 'romaji' => 'kyu'], ['char' => 'きょ', 'romaji' => 'kyo'],
    ['char' => 'しゃ', 'romaji' => 'sha'], ['char' => 'しゅ', 'romaji' => 'shu'], ['char' => 'しょ', 'romaji' => 'sho'],
    ['char' => 'ちゃ', 'romaji' => 'cha'], ['char' => 'ちゅ', 'romaji' => 'chu'], ['char' => 'ちょ', 'romaji' => 'cho'],
    ['char' => 'にゃ', 'romaji' => 'nya'], ['char' => 'にゅ', 'romaji' => 'nyu'], ['char' => 'にょ', 'romaji' => 'nyo'],
    ['char' => 'ひゃ', 'romaji' => 'hya'], ['char' => 'ひゅ', 'romaji' => 'hyu'], ['char' => 'ひょ', 'romaji' => 'hyo'],
    ['char' => 'みゃ', 'romaji' => 'mya'], ['char' => 'みゅ', 'romaji' => 'myu'], ['char' => 'みょ', 'romaji' => 'myo'],
    ['char' => 'りゃ', 'romaji' => 'rya'], ['char' => 'りゅ', 'romaji' => 'ryu'], ['char' => 'りょ', 'romaji' => 'ryo'],
    ['char' => 'ぎゃ', 'romaji' => 'gya'], ['char' => 'ぎゅ', 'romaji' => 'gyu'], ['char' => 'ぎょ', 'romaji' => 'gyo'],
    ['char' => 'じゃ', 'romaji' => 'ja'],  ['char' => 'じゅ', 'romaji' => 'ju'],  ['char' => 'じょ', 'romaji' => 'jo'],
    ['char' => 'びゃ', 'romaji' => 'bya'], ['char' => 'びゅ', 'romaji' => 'byu'], ['char' => 'びょ', 'romaji' => 'byo'],
    ['char' => 'ぴゃ', 'romaji' => 'pya'], ['char' => 'ぴゅ', 'romaji' => 'pyu'], ['char' => 'ぴょ', 'romaji' => 'pyo']
];
?>

<div class="space-y-8 max-w-5xl mx-auto">
    <div class="flex justify-start">
        <a href="<?= APP_URL ?>/user/dashboard.php" class="px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-sakura-50 dark:hover:bg-gray-700 transition shadow-sm border border-gray-100 dark:border-gray-700 font-bold flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
        </a>
    </div>
    
    <!-- Header Card -->
    <div class="glass p-8 rounded-3xl relative overflow-hidden bg-gradient-to-br from-sakura-100 to-white dark:from-sakura-900/40 dark:to-gray-800 shadow-sm border border-sakura-200 dark:border-gray-700">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 text-[200px] font-black text-sakura-200/50 dark:text-sakura-800/30 select-none z-0">
            あ
        </div>
        <div class="relative z-10 flex flex-col md:flex-row gap-8 items-center">
            <div class="w-32 h-32 bg-white dark:bg-gray-800 rounded-full shadow-lg flex items-center justify-center flex-shrink-0 border-4 border-sakura-300">
                <span class="text-6xl font-black text-sakura-500">あ</span>
            </div>
            <div>
                <h1 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">Hiragana (ひらがな)</h1>
                <p class="text-gray-600 dark:text-gray-300 max-w-xl">
                    Hiragana adalah alfabet dasar bahasa Jepang yang digunakan untuk kata-kata asli Jepang. Klik pada huruf untuk melihat urutan goresan (stroke) animasinya!
                </p>
            </div>
        </div>
    </div>

    <!-- Seion (Huruf Dasar) -->
    <div class="space-y-4">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white border-b-2 border-sakura-300 pb-2 inline-block">1. Huruf Dasar (Seion)</h2>
        <div class="grid grid-cols-5 gap-3 md:gap-4">
            <?php foreach($seion as $item): ?>
                <?php if($item['char'] !== ''): ?>
                    <div onclick="showStroke('<?= $item['char'] ?>', '<?= $item['romaji'] ?>')" class="glass rounded-2xl p-4 flex flex-col items-center justify-center cursor-pointer hover:bg-sakura-50 dark:hover:bg-gray-700 transition transform hover:-translate-y-1 shadow-sm border border-gray-100 dark:border-gray-700">
                        <span class="text-4xl md:text-5xl font-black text-gray-800 dark:text-white mb-2"><?= $item['char'] ?></span>
                        <span class="text-sm font-bold text-sakura-500"><?= $item['romaji'] ?></span>
                    </div>
                <?php else: ?>
                    <div></div> <!-- Empty Grid Item -->
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Dakuon & Handakuon -->
    <div class="space-y-4 pt-4">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white border-b-2 border-sakura-300 pb-2 inline-block">2. Tenten (") & Maru (o)</h2>
        <div class="bg-blue-50 dark:bg-blue-900/30 border-l-4 border-blue-400 p-4 rounded-r-xl shadow-sm text-sm text-gray-700 dark:text-gray-300 mb-4">
            <p><strong>Tenten ( ゛ ) dan Maru ( ゜ )</strong> digunakan untuk mengubah bunyi konsonan pada huruf dasar. 
            <br>• <strong>Tenten</strong> mengubah bunyi: K <i class="fas fa-arrow-right mx-1 text-xs text-blue-400"></i> G, S <i class="fas fa-arrow-right mx-1 text-xs text-blue-400"></i> Z/J, T <i class="fas fa-arrow-right mx-1 text-xs text-blue-400"></i> D, dan H <i class="fas fa-arrow-right mx-1 text-xs text-blue-400"></i> B.
            <br>• <strong>Maru</strong> hanya ditambahkan pada deret H untuk mengubah bunyinya menjadi P.</p>
        </div>
        <div class="grid grid-cols-5 gap-3 md:gap-4">
            <?php foreach($dakuon as $item): ?>
                <div onclick="showStroke('<?= $item['char'] ?>', '<?= $item['romaji'] ?>')" class="glass rounded-2xl p-4 flex flex-col items-center justify-center cursor-pointer hover:bg-sakura-50 dark:hover:bg-gray-700 transition transform hover:-translate-y-1 shadow-sm border border-gray-100 dark:border-gray-700">
                    <span class="text-4xl md:text-5xl font-black text-gray-800 dark:text-white mb-2"><?= $item['char'] ?></span>
                    <span class="text-sm font-bold text-sakura-500"><?= $item['romaji'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Yoon -->
    <div class="space-y-4 pt-4">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white border-b-2 border-sakura-300 pb-2 inline-block">3. Huruf Gabungan (Yoon)</h2>
        <div class="bg-purple-50 dark:bg-purple-900/30 border-l-4 border-purple-400 p-4 rounded-r-xl shadow-sm text-sm text-gray-700 dark:text-gray-300 mb-4">
            <p><strong>Yoon (Gabungan)</strong> dibentuk dengan menempelkan huruf <strong>ya, yu, atau yo kecil</strong> (ゃ, ゅ, ょ) di samping huruf berakhiran vokal "i" (seperti ki, shi, chi, ni, dll). Bunyinya dilebur menjadi satu ketukan (contoh: Ki + ya = Kya).</p>
        </div>
        <div class="grid grid-cols-3 md:grid-cols-6 gap-3 md:gap-4">
            <?php foreach($yoon as $item): ?>
                <div onclick="showStroke('<?= $item['char'] ?>', '<?= $item['romaji'] ?>')" class="glass rounded-2xl p-3 flex flex-col items-center justify-center cursor-pointer hover:bg-sakura-50 dark:hover:bg-gray-700 transition transform hover:-translate-y-1 shadow-sm border border-gray-100 dark:border-gray-700">
                    <span class="text-3xl md:text-4xl font-black text-gray-800 dark:text-white mb-1"><?= $item['char'] ?></span>
                    <span class="text-xs font-bold text-sakura-500"><?= $item['romaji'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Modal SVG Stroke -->
<div id="strokeModal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeStrokeModal()"></div>
    <div class="relative bg-white dark:bg-gray-800 w-[95%] max-w-2xl rounded-3xl shadow-2xl p-6 md:p-8 transform scale-95 opacity-0 transition-all duration-300" id="strokeModalContent">
        <button onclick="closeStrokeModal()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 text-gray-500 hover:text-red-500 transition z-10">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-1" id="modalRomajiTitle">Romaji</h3>
            <p class="text-sm text-sakura-500 font-semibold">Pelafalan dan Latihan Menulis</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Left: Stroke Order -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm font-bold text-gray-600 dark:text-gray-300 text-center flex-1 pl-6">Urutan Goresan</p>
                    <button onclick="replayAnimation()" class="text-xs px-2.5 py-1 bg-sakura-100 dark:bg-sakura-900/30 text-sakura-600 dark:text-sakura-400 rounded-lg hover:bg-sakura-200 transition font-bold" title="Ulang Animasi">
                        <i class="fas fa-redo mr-1"></i> Ulang
                    </button>
                </div>
                <div class="w-full h-48 mx-auto border-4 border-dashed border-gray-200 dark:border-gray-600 rounded-2xl relative flex items-center justify-center overflow-hidden bg-gray-50 dark:bg-gray-900" id="svgContainer">
                    <i class="fas fa-spinner fa-spin text-3xl text-sakura-500" id="svgLoading"></i>
                </div>
            </div>

            <!-- Right: Practice Canvas -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm font-bold text-gray-600 dark:text-gray-300 text-center flex-1 pl-6">Coba Menulis</p>
                    <button onclick="clearCanvas()" class="text-xs px-2 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200 transition" title="Hapus Papan">
                        <i class="fas fa-eraser"></i> Hapus
                    </button>
                </div>
                <div class="w-full h-48 mx-auto border-4 border-solid border-sakura-200 dark:border-sakura-800 rounded-2xl relative overflow-hidden bg-white dark:bg-gray-800 cursor-crosshair">
                    <div class="absolute inset-0 pointer-events-none border-b border-r border-gray-100 dark:border-gray-700 w-full h-full" style="background-image: linear-gradient(#e5e7eb 1px, transparent 1px), linear-gradient(90deg, #e5e7eb 1px, transparent 1px); background-size: 50% 50%;"></div>
                    <canvas id="practiceCanvas" class="absolute inset-0 w-full h-full touch-none"></canvas>
                </div>
            </div>
        </div>

        <!-- Pronunciation Button -->
        <button onclick="playAudio()" class="w-full py-3 bg-sakura-500 hover:bg-sakura-600 text-white font-bold rounded-xl transition shadow-lg shadow-pink-300/30 flex items-center justify-center">
            <i class="fas fa-volume-up mr-2"></i> Dengarkan Pelafalan
        </button>
    </div>
</div>

<!-- SVG Animation CSS -->
<style>
    @keyframes dash {
        to {
            stroke-dashoffset: 0;
        }
    }

    @keyframes dash {
        to {
            stroke-dashoffset: 0;
        }
    }

    /* Style for SVG content to fit */
    #svgContainer svg {
        width: 100%;
        height: 100%;
    }
    
    /* Make SVG strokes visible and styled properly */
    #svgContainer svg path {
        fill: none;
        stroke-width: 4;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
</style>

<script>
    function showStroke(char, romaji) {
        document.getElementById('modalRomajiTitle').textContent = romaji.toUpperCase();
        document.getElementById('modalRomajiTitle').dataset.char = char;
        
        document.getElementById('strokeModal').classList.remove('hidden');
        document.getElementById('strokeModal').classList.add('flex');
        
        // Timeout for animation scale
        setTimeout(() => {
            document.getElementById('strokeModalContent').classList.remove('scale-95', 'opacity-0');
            document.getElementById('strokeModalContent').classList.add('scale-100', 'opacity-100');
            
            // Initialize canvas after modal is visible so dimensions are correct
            initCanvas();
            clearCanvas();
        }, 10);
        
        const svgContainer = document.getElementById('svgContainer');
        
        // Show loading
        svgContainer.innerHTML = '<i class="fas fa-spinner fa-spin text-3xl text-sakura-500" id="svgLoading"></i>';

        // Jika huruf gabungan (Yoon) ada 2 huruf, kita ambil keduanya
        const fetchPromises = Array.from(char).map(c => 
            fetch(`<?= APP_URL ?>/api/get_stroke_order.php?char=${c}`).then(res => res.json())
        );

        Promise.all(fetchPromises)
            .then(results => {
                let allSvgHtml = '';
                let hasError = false;
                let errorMsg = '';

                results.forEach(data => {
                    if(data.success) {
                        allSvgHtml += `<div class="w-32 h-32 flex-shrink-0">${data.svg}</div>`;
                    } else {
                        hasError = true;
                        errorMsg = data.error;
                    }
                });

                if(!hasError) {
                    // Render SVG side by side
                    svgContainer.innerHTML = `<div class="flex items-center justify-center space-x-2 w-full">${allSvgHtml}</div>`;
                    
                    const paths = svgContainer.querySelectorAll('path');
                    const strokeColors = [
                        '#ff5c8a', // Sakura (Stroke 1)
                        '#3b82f6', // Blue (Stroke 2)
                        '#10b981', // Emerald (Stroke 3)
                        '#f59e0b', // Amber (Stroke 4)
                        '#a855f7', // Purple (Stroke 5)
                        '#14b8a6', // Teal (Stroke 6)
                        '#ef4444', // Red (Stroke 7)
                        '#8b5cf6', // Violet (Stroke 8)
                        '#f97316'  // Orange (Stroke 9+)
                    ];
                    
                    paths.forEach((path, index) => {
                        path.style.stroke = strokeColors[index % strokeColors.length];
                        const length = path.getTotalLength() + 5; // Extra padding
                        path.style.strokeDasharray = length;
                        path.style.strokeDashoffset = length;
                        // Delay animation sequentially across ALL SVGs seamlessly
                        path.style.animation = `dash 1s ease-in-out forwards ${index * 0.8}s`;
                    });
                } else {
                    svgContainer.innerHTML = `<span class="text-sm text-red-500 px-4">${errorMsg}</span>`;
                }
            })
            .catch(err => {
                svgContainer.innerHTML = `<span class="text-sm text-red-500">Gagal memuat animasi stroke.</span>`;
            });
    }

    function closeStrokeModal() {
        document.getElementById('strokeModalContent').classList.remove('scale-100', 'opacity-100');
        document.getElementById('strokeModalContent').classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            document.getElementById('strokeModal').classList.add('hidden');
            document.getElementById('strokeModal').classList.remove('flex');
        }, 300);
    }

    function playAudio() {
        const char = document.getElementById('modalRomajiTitle').dataset.char;
        
        const msg = new SpeechSynthesisUtterance();
        msg.text = char; // Pelafalan menggunakan huruf asli (native)
        msg.lang = 'ja-JP';
        msg.rate = 0.8; // Agak diperlambat agar terdengar jelas
        
        // Gunakan suara native Jepang jika tersedia di device pengguna
        const voices = window.speechSynthesis.getVoices();
        const jaVoice = voices.find(v => v.lang === 'ja-JP' || v.lang.includes('ja'));
        if (jaVoice) {
            msg.voice = jaVoice;
        }
        
        window.speechSynthesis.speak(msg);
    }

    // Drawing Canvas Logic
    const canvas = document.getElementById('practiceCanvas');
    const ctx = canvas.getContext('2d');
    let isDrawing = false;
    let lastX = 0;
    let lastY = 0;

    function initCanvas() {
        const rect = canvas.parentElement.getBoundingClientRect();
        canvas.width = rect.width;
        canvas.height = rect.height;
        ctx.strokeStyle = '#4b5563'; // gray-600
        if(document.documentElement.classList.contains('dark')) {
            ctx.strokeStyle = '#e5e7eb'; // gray-200
        }
        ctx.lineJoin = 'round';
        ctx.lineCap = 'round';
        ctx.lineWidth = 6;
    }

    function draw(e) {
        if (!isDrawing) return;
        e.preventDefault();
        
        const rect = canvas.getBoundingClientRect();
        let clientX = e.clientX || (e.touches && e.touches[0].clientX);
        let clientY = e.clientY || (e.touches && e.touches[0].clientY);
        
        const x = clientX - rect.left;
        const y = clientY - rect.top;

        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(x, y);
        ctx.stroke();
        [lastX, lastY] = [x, y];
    }

    canvas.addEventListener('mousedown', (e) => {
        isDrawing = true;
        const rect = canvas.getBoundingClientRect();
        lastX = e.clientX - rect.left;
        lastY = e.clientY - rect.top;
    });
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', () => isDrawing = false);
    canvas.addEventListener('mouseout', () => isDrawing = false);

    // Touch events
    canvas.addEventListener('touchstart', (e) => {
        isDrawing = true;
        const rect = canvas.getBoundingClientRect();
        lastX = e.touches[0].clientX - rect.left;
        lastY = e.touches[0].clientY - rect.top;
        e.preventDefault();
    }, {passive: false});
    canvas.addEventListener('touchmove', draw, {passive: false});
    canvas.addEventListener('touchend', () => isDrawing = false);
    canvas.addEventListener('touchcancel', () => isDrawing = false);

    function clearCanvas() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
    
    function replayAnimation() {
        const svgContainer = document.getElementById('svgContainer');
        const paths = svgContainer.querySelectorAll('path');
        
        // 1. Matikan semua animasi terlebih dahulu
        paths.forEach((path) => {
            path.style.animation = 'none';
        });
        
        // 2. Memicu reflow pada HTML container (offsetWidth valid pada div)
        void svgContainer.offsetWidth;
        
        // 3. Pasang kembali animasi secara berurutan
        paths.forEach((path, index) => {
            path.style.animation = `dash 1s ease-in-out forwards ${index * 0.8}s`;
        });
    }
    
    window.addEventListener('resize', () => {
        if(!document.getElementById('strokeModal').classList.contains('hidden')) {
            initCanvas();
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>
