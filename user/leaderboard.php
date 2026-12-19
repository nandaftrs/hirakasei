
<?php
require_once '../config/app.php';
require_once '../functions/auth.php';

requireLogin();


// ========================================
// AMBIL LEADERBOARD OPT-IN
// ========================================

$stmt = $db->query("
    SELECT
        id,
        leaderboard_alias,
        xp,
        level
    FROM users
    WHERE role = 'user'
      AND leaderboard_opt_in = 1
      AND leaderboard_alias IS NOT NULL
      AND TRIM(leaderboard_alias) <> ''
    ORDER BY
        xp DESC,
        level DESC,
        id ASC
    LIMIT 50
");

$leaderboard = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// STATUS PENGGUNA SAAT INI
// ========================================

$stmtMe = $db->prepare("
    SELECT
        leaderboard_alias,
        leaderboard_opt_in
    FROM users
    WHERE id = ?
");

$stmtMe->execute([
    (int) $_SESSION['user_id']
]);

$me = $stmtMe->fetch(PDO::FETCH_ASSOC) ?: [];

$participating = (
    ($_SESSION['role'] ?? '') === 'user'
)
    && (int) (
        $me['leaderboard_opt_in'] ?? 0
    ) === 1
    && trim((string) (
        $me['leaderboard_alias'] ?? ''
    )) !== '';


// ========================================
// CARI PERINGKAT PENGGUNA
// ========================================

$currentUserRank = 0;

foreach ($leaderboard as $index => $participant) {

    if (
        (int) $participant['id'] ===
        (int) $_SESSION['user_id']
    ) {
        $currentUserRank = $index + 1;
        break;
    }

}


$page_title = 'Papan Peringkat';
include '../includes/header.php';
?>


<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8 pb-8">


    <!-- ====================================
         HEADER LEADERBOARD
    ===================================== -->

    <div class="text-center">

        <h2
            class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 mb-3 tracking-tight"
        >
            Papan Peringkat 🏆
        </h2>

        <p
            class="text-gray-600 dark:text-gray-300 text-sm sm:text-base max-w-2xl mx-auto"
        >
            Peringkat hingga 50 pembelajar berdasarkan XP.
            Hanya peserta yang secara sukarela memilih
            tampil yang disertakan.
        </p>

    </div>


    <!-- ====================================
         STATUS PRIVASI
    ===================================== -->

    <section
        class="glass rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-sakura-100 dark:border-gray-700"
        aria-label="Status privasi leaderboard"
    >

        <div class="flex items-start gap-3 min-w-0">

            <div
                class="w-10 h-10 rounded-xl bg-sakura-100 dark:bg-gray-700 text-sakura-500 flex items-center justify-center shrink-0"
            >

                <i
                    class="fas <?= $participating ? 'fa-eye' : 'fa-eye-slash' ?>"
                    aria-hidden="true"
                ></i>

            </div>

            <div class="min-w-0">

                <h3 class="font-bold text-gray-800 dark:text-white">

                    <?= $participating
                        ? 'Anda ikut papan peringkat'
                        : 'Privasi papan peringkat aktif' ?>

                </h3>

                <p
                    class="text-sm text-gray-600 dark:text-gray-300 mt-1 leading-6"
                >

                    <?php if (!$participating): ?>

                        Akun Anda tidak ditampilkan.
                        Anda dapat mengaktifkan partisipasi
                        dengan membuat alias di pengaturan profil.

                    <?php elseif ($currentUserRank > 0): ?>

                        Alias

                        <strong>
                            <?= htmlspecialchars(
                                (string) $me['leaderboard_alias'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>

                        berada di peringkat
                        #<?= $currentUserRank ?> dari daftar ini.

                    <?php else: ?>

                        Anda telah ikut serta,
                        tetapi belum masuk 50 besar.

                    <?php endif; ?>

                </p>

            </div>

        </div>


        <!-- TOMBOL PENGATURAN -->
        <a
            href="edit-profile.php"
            class="inline-flex items-center justify-center gap-2 whitespace-nowrap px-5 py-3 rounded-xl bg-sakura-500 hover:bg-sakura-600 text-white font-bold text-sm transition"
        >
            <i
                class="fas fa-cog"
                aria-hidden="true"
            ></i>

            Atur Privasi
        </a>

    </section>


    <!-- ====================================
         DAFTAR LEADERBOARD
    ===================================== -->

    <section
        class="glass rounded-3xl overflow-hidden shadow-sm"
        aria-labelledby="ranking-title"
    >

        <div
            class="p-4 sm:p-6 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex flex-wrap justify-between items-center gap-2"
        >

            <h3
                id="ranking-title"
                class="font-bold text-gray-800 dark:text-white"
            >
                Klasemen Pembelajar
            </h3>

            <?php if ($currentUserRank > 0): ?>

                <span
                    class="text-sm font-semibold bg-sakura-100 text-sakura-600 dark:bg-sakura-900/30 dark:text-sakura-400 px-3 py-1 rounded-full"
                >
                    Peringkat Anda: #<?= $currentUserRank ?>
                </span>

            <?php endif; ?>

        </div>


        <!-- LEADERBOARD KOSONG -->
        <?php if (empty($leaderboard)): ?>

            <div class="text-center py-12 px-5">

                <i
                    class="fas fa-user-shield text-4xl text-sakura-400 mb-4"
                    aria-hidden="true"
                ></i>

                <p class="font-bold text-gray-800 dark:text-white">
                    Belum ada peserta yang memilih tampil.
                </p>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Jadilah peserta pertama dengan mengaktifkan
                    papan peringkat melalui pengaturan profil.
                </p>

            </div>


        <!-- DAFTAR PESERTA -->
        <?php else: ?>

            <ol class="divide-y divide-gray-100 dark:divide-gray-700">

                <?php foreach ($leaderboard as $index => $participant): ?>

                    <?php
                    $isCurrent = (
                        (int) $participant['id'] ===
                        (int) $_SESSION['user_id']
                    );

                    $medal = [
                        0 => 'fa-medal text-yellow-400',
                        1 => 'fa-medal text-gray-400',
                        2 => 'fa-medal text-orange-400'
                    ][$index] ?? null;
                    ?>

                    <li
                        class="flex items-center justify-between gap-2 sm:gap-4 p-3 sm:p-5 transition hover:bg-gray-50 dark:hover:bg-gray-800/50 <?= $isCurrent ? 'bg-sakura-50/60 dark:bg-sakura-900/10' : '' ?>"
                    >

                        <!-- BAGIAN KIRI -->
                        <div class="flex items-center gap-3 sm:gap-5 min-w-0 flex-1">


                            <!-- POSISI -->
                            <div
                                class="w-8 sm:w-10 shrink-0 text-center flex items-center justify-center"
                            >

                                <?php if ($medal): ?>

                                    <i
                                        class="fas <?= $medal ?> text-xl sm:text-2xl"
                                        aria-label="Peringkat <?= $index + 1 ?>"
                                    ></i>

                                <?php else: ?>

                                    <span
                                        class="font-bold text-gray-500 dark:text-gray-400"
                                    >
                                        <?= $index + 1 ?>
                                    </span>

                                <?php endif; ?>

                            </div>


                            <!-- AVATAR UMUM -->
                            <div
                                class="w-10 h-10 sm:w-12 sm:h-12 bg-sakura-100 dark:bg-gray-700 text-sakura-500 rounded-full flex items-center justify-center shrink-0"
                            >
                                <i
                                    class="fas fa-user text-lg"
                                    aria-hidden="true"
                                ></i>
                            </div>


                            <!-- ALIAS DAN LEVEL -->
                            <div class="min-w-0">

                                <div class="flex items-center flex-wrap gap-1.5">

                                    <span
                                        class="font-bold text-gray-800 dark:text-white text-sm sm:text-lg break-words"
                                    >
                                        <?= htmlspecialchars(
                                            (string) $participant['leaderboard_alias'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </span>

                                    <?php if ($isCurrent): ?>

                                        <span
                                            class="text-[10px] uppercase font-bold bg-sakura-500 text-white px-2 py-0.5 rounded-full"
                                        >
                                            Anda
                                        </span>

                                    <?php endif; ?>

                                </div>

                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    Level <?= (int) $participant['level'] ?>
                                </p>

                            </div>

                        </div>


                        <!-- JUMLAH XP -->
                        <div class="shrink-0 text-right">

                            <span
                                class="font-black text-gray-700 dark:text-gray-200 text-base sm:text-xl"
                            >
                                <?= number_format(
                                    (int) $participant['xp'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </span>

                            <span
                                class="text-[10px] sm:text-xs text-gray-500 dark:text-gray-400 font-bold ml-1"
                            >
                                XP
                            </span>

                        </div>

                    </li>

                <?php endforeach; ?>

            </ol>

        <?php endif; ?>

    </section>


    <!-- CATATAN PRIVASI -->
    <p
        class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 text-center leading-6"
    >
        Alias bukan identitas anonim sepenuhnya.
        Jangan mencantumkan data pribadi dalam alias.
        Anda dapat menarik persetujuan kapan saja
        melalui Pengaturan Akun.
    </p>

</div>


<?php include '../includes/footer.php'; ?>
