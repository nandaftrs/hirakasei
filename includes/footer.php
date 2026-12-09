        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Toggle Dark Mode
        const html = document.querySelector('html');
        const themeToggle = document.getElementById('theme-toggle');
        
        // Check local storage for theme
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }

        if(themeToggle) {
            themeToggle.addEventListener('click', () => {
                html.classList.toggle('dark');
                if (html.classList.contains('dark')) {
                    localStorage.setItem('theme', 'dark');
                } else {
                    localStorage.setItem('theme', 'light');
                }
            });
        }

        // Mobile Sidebar Toggle
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('close-sidebar-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('opacity-0');
            overlay.classList.toggle('pointer-events-none');
        }

        if(mobileBtn && sidebar) {
            mobileBtn.addEventListener('click', toggleSidebar);
        }
        
        if(closeBtn) {
            closeBtn.addEventListener('click', toggleSidebar);
        }

        if(overlay) {
            overlay.addEventListener('click', toggleSidebar);
        }

        // Gamification Popups
        <?php if(isset($_SESSION['level_up'])): ?>
            Swal.fire({
                title: 'Level Up! 🎉',
                text: 'Selamat! Kamu telah mencapai Level <?= $_SESSION['level_up'] ?>!',
                imageUrl: 'https://cdn-icons-png.flaticon.com/512/3176/3176294.png',
                imageWidth: 100,
                imageHeight: 100,
                confirmButtonText: 'Lanjutkan',
                confirmButtonColor: '#ff5c8a',
                background: html.classList.contains('dark') ? '#1e293b' : '#fff',
                color: html.classList.contains('dark') ? '#fff' : '#1f2937',
                backdrop: `rgba(255, 92, 138, 0.4)`,
                timer: 7000,
                timerProgressBar: true
            });
            <?php unset($_SESSION['level_up']); ?>
        <?php endif; ?>

        <?php if(isset($_SESSION['new_badges']) && !empty($_SESSION['new_badges'])): ?>
            <?php 
                $badgeName = addslashes($_SESSION['new_badges'][0]['name']);
                $badgeIcon = addslashes($_SESSION['new_badges'][0]['icon_path']);
            ?>
            setTimeout(() => {
                Swal.fire({
                    title: 'Badge Baru Didapatkan! 🏆',
                    html: `
                        <div class="mb-4">
                            <div style="font-size: 4rem;" class="text-yellow-500 my-4 text-center">
                                <?php if(strpos($badgeIcon, 'fa-') !== false): ?>
                                    <i class="<?= $badgeIcon ?>"></i>
                                <?php else: ?>
                                    <img src="<?= APP_URL ?>/assets/images/badges/<?= $badgeIcon ?>" style="width: 80px; height: 80px; margin: 0 auto;">
                                <?php endif; ?>
                            </div>
                            <h3 class="font-bold text-xl"><?= $badgeName ?></h3>
                        </div>
                    `,
                    confirmButtonText: 'Keren!',
                    confirmButtonColor: '#eab308',
                    background: html.classList.contains('dark') ? '#1e293b' : '#fff',
                    color: html.classList.contains('dark') ? '#fff' : '#1f2937',
                    showClass: {
                        popup: 'animate__animated animate__tada'
                    },
                    timer: 7000,
                    timerProgressBar: true
                });
            }, 1000); // Tampilkan setelah popup level up (jika ada)
            <?php unset($_SESSION['new_badges']); ?>
        <?php endif; ?>
    
        </script>

<!-- Global Logout Confirmation -->
<?php

    require_once __DIR__ . '/../functions/auth.php';

    hkRenderLogoutConfirmation();

?>

</body>
</html>