<?php
// Memanggil pengaturan database secara global untuk seluruh halaman web
// Cukup panggil variabel global yang sudah disiapkan Controller
$settings = $global_settings;
$siteName = $settings['site_name'] ?? 'Open Donasi';
// ... dan seterusnya
$siteLogo    = $settings['site_logo'] ?? 'assets/images/logo.png';
$siteContact = $settings['site_contact'] ?? 'info@example.com';
$siteBank    = $settings['site_bank'] ?? 'Belum ada data rekening';
$siteOwner   = $settings['site_owner'] ?? 'Lembaga Kebaikan';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title ?? $siteName) ?></title>

    <meta property="og:type" content="article">
    <meta property="og:title" content="<?= esc($page_title ?? $siteName) ?>">
    <meta property="og:description" content="<?= esc($page_desc ?? 'Program Donasi Kebaikan') ?>">
    <meta property="og:image" content="<?= esc($meta_image ?? base_url($siteLogo)) ?>">
    <meta property="og:url" content="<?= current_url() ?>">

    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url(esc($siteLogo)) ?>">
    <meta name="theme-color" content="#2c7a7b">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Penyesuaian ukuran SweetAlert2 agar nyaman untuk layar mobile */
        .swal2-popup {
            font-size: 0.85rem !important;
            padding: 1.25rem !important;
            width: 85% !important;
            max-width: 380px !important;
            border-radius: 12px !important;
        }

        .swal2-title {
            font-size: 1.2rem !important;
        }
    </style>

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

</head>

<body>
    <header>
        <!-- Tambahkan flex-wrap dan gap di container header -->
        <div class="container" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 15px;">
            <div class="logo">
                <a href="<?= base_url() ?>">
                    <img src="<?= base_url(esc($siteLogo)) ?>" alt="Logo <?= esc($siteName) ?>" height="40" style="border-radius: 4px;">
                </a>
            </div>

            <!-- Tambahkan display: flex dan flex-wrap di nav -->
            <nav style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; font-size: 14px;">
                <a href="<?= base_url() ?>" style="font-weight: bold; text-decoration: none; color: #2c7a7b;">Home</a>

                <?php if (session()->has('admin')) : ?>
                    <span style="color: #cbd5e0;">|</span>
                    <a href="<?= base_url('admin/dashboard') ?>" style="text-decoration: none; color: #d69e2e;">Dashboard</a>

                    <span style="color: #cbd5e0;">|</span>
                    <a href="<?= base_url('admin/log-keamanan') ?>" style="text-decoration: none; color: #38a169;">Log Keamanan</a>

                    <span style="color: #cbd5e0;">|</span>
                    <a href="<?= base_url('logout') ?>" style="text-decoration: none; color: #e53e3e;">Logout</a>
                <?php else : ?>
                    <span style="color: #cbd5e0;">|</span>
                    <a href="<?= base_url('tentang') ?>" style="text-decoration: none; color: #4a5568;">Tentang</a>

                    <span style="color: #cbd5e0;">|</span>
                    <a href="<?= base_url('login') ?>" style="text-decoration: none; color: #4a5568;">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?= $this->renderSection('content') ?>

    <footer style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 20px 10px; margin-top: 40px; font-size: 13px; color: #4a5568;">
        <div class="container" style="max-width: 800px; margin: 0 auto; text-align: center;">

            <!-- Baris Informasi Kontak & Rekening -->
            <div style="margin-bottom: 10px;">
                <span style="margin: 0 10px; display: inline-block;">
                    <i class="bi bi-headset"></i> <?= esc($siteContact) ?>
                </span>
                <span style="margin: 0 10px; display: inline-block;">
                    <i class="bi bi-bank"></i> <strong><?= esc($siteBank) ?></strong>
                </span>
            </div>

            <!-- Baris Copyright -->
            <div style="border-top: 1px solid #e2e8f0; padding-top: 10px; color: #718096;">
                &copy; <?= date('Y') ?> <strong><?= esc($siteName) ?></strong> | Dikelola oleh <?= esc($siteOwner) ?>
            </div>

        </div>
    </footer>
</body>

</html>