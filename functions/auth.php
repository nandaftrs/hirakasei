<?php
// functions/auth.php

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Silakan login terlebih dahulu.";
        header("Location: " . APP_URL . "/auth/login.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $_SESSION['error'] = "Akses ditolak. Anda bukan admin.";
        header("Location: " . APP_URL . "/user/dashboard.php");
        exit;
    }
}

function requireGuest() {
    if (isLoggedIn()) {
        if (isAdmin()) {
            header("Location: " . APP_URL . "/admin/dashboard.php");
        } else {
            header("Location: " . APP_URL . "/user/dashboard.php");
        }
        exit;
    }
}


// ==========================================
// LOGOUT CONFIRMATION & CSRF PROTECTION
// ==========================================

function hkLogoutCsrfToken() {

    if (
        empty($_SESSION['csrf_logout']) ||
        !is_string($_SESSION['csrf_logout'])
    ) {

        $_SESSION['csrf_logout'] = bin2hex(random_bytes(32));

    }

    return $_SESSION['csrf_logout'];

}


// ==========================================
// RENDER GLOBAL LOGOUT CONFIRMATION
// ==========================================

function hkRenderLogoutConfirmation($logoutUrl = null) {

    // Tidak menampilkan konfirmasi untuk pengunjung.
    if (!isLoggedIn()) {
        return;
    }

    if ($logoutUrl === null) {
        $logoutUrl = APP_URL . '/auth/logout.php';
    }

    $logoutToken = hkLogoutCsrfToken();

    ?>

    <!-- Hidden Logout Form -->
    <form
        id="hkLogoutForm"
        action="<?= htmlspecialchars($logoutUrl, ENT_QUOTES, 'UTF-8') ?>"
        method="POST"
        hidden
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($logoutToken, ENT_QUOTES, 'UTF-8') ?>"
        >

    </form>


    <!-- Global Logout Confirmation -->
    <script>
        (function () {

            'use strict';

            const logoutForm = document.getElementById('hkLogoutForm');

            if (!logoutForm) {
                return;
            }

            let confirmationOpen = false;


            // ==========================================
            // DETEKSI SELURUH TAUTAN LOGOUT
            // ==========================================

            document.addEventListener('click', async function (event) {

                const link = event.target.closest('a[href]');

                if (!link || link.href !== logoutForm.action) {
                    return;
                }


                // Jika SweetAlert2 gagal dimuat,
                // gunakan halaman konfirmasi cadangan.
                if (
                    typeof window.Swal === 'undefined' ||
                    typeof window.Swal.fire !== 'function'
                ) {
                    return;
                }

                event.preventDefault();

                if (confirmationOpen) {
                    return;
                }

                confirmationOpen = true;


                // Deteksi tema aktif.
                const isDarkMode =
                    document.documentElement.classList.contains('dark');


                try {

                    const result = await Swal.fire({

                        title: 'Keluar dari Hirakasei?',

                        text: 'Apakah kamu yakin ingin mengakhiri sesi saat ini? Kamu dapat masuk kembali kapan saja.',

                        icon: 'question',

                        iconHtml: '<i class="fas fa-sign-out-alt" aria-hidden="true"></i>',

                        iconColor: '#ff5c8a',

                        showCancelButton: true,

                        confirmButtonText: 'Ya, Keluar',

                        cancelButtonText: 'Batal',

                        confirmButtonColor: '#c72d5c',

                        cancelButtonColor: '#64748b',

                        reverseButtons: true,

                        focusCancel: true,

                        allowOutsideClick: false,

                        allowEscapeKey: true,

                        background: isDarkMode
                            ? '#1e293b'
                            : '#ffffff',

                        color: isDarkMode
                            ? '#f8fafc'
                            : '#374151',

                        backdrop: isDarkMode
                            ? 'rgba(0, 0, 0, 0.65)'
                            : 'rgba(92, 67, 87, 0.35)',

                        width: 410,

                        padding: '1.5rem',

                        customClass: {

                            popup: 'hk-logout-popup',

                            title: 'hk-logout-title',

                            confirmButton: 'hk-logout-button',

                            cancelButton: 'hk-logout-button'

                        }

                    });


                    // Logout hanya jika pengguna menyetujui.
                    if (result.isConfirmed) {

                        logoutForm.submit();

                    }

                } catch (error) {

                    // Jika dialog mengalami kendala,
                    // buka halaman konfirmasi cadangan.
                    window.location.assign(logoutForm.action);

                } finally {

                    confirmationOpen = false;

                }

            });

        })();
    </script>


    <style>

        .hk-logout-popup {

            border-radius: 24px !important;

            font-family: 'Nunito', sans-serif !important;

        }

        .hk-logout-title {

            font-size: 1.5rem !important;

            font-weight: 800 !important;

        }

        .hk-logout-button {

            border-radius: 12px !important;

            padding: 12px 22px !important;

            font-weight: 700 !important;

            min-height: 44px;

        }

        @media (max-width: 480px) {

            .hk-logout-title {

                font-size: 1.25rem !important;

            }

            .hk-logout-popup {

                border-radius: 20px !important;

            }

        }

    </style>

    <?php

}

