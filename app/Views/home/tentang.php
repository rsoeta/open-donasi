<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* Sedikit penyesuaian agar tabel/list dari TinyMCE terlihat rapi di front-end */
    .tinymce-content p {
        margin-bottom: 15px;
    }

    .tinymce-content ul,
    .tinymce-content ol {
        padding-left: 20px;
        margin-bottom: 15px;
    }

    .tinymce-content a {
        color: #2c7a7b;
        text-decoration: none;
    }

    .tinymce-content a:hover {
        text-decoration: underline;
    }
</style>

<main style="max-width:800px; margin:40px auto; padding:0 20px;">
    <div style="background:white; padding:40px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; line-height: 1.8; color: #4a5568;">

        <h1 style="color: #2c7a7b; margin-top: 0; text-align: center; margin-bottom: 30px;">Tentang Kami</h1>

        <div style="text-align: center; margin-bottom: 30px;">
            <img src="<?= base_url(esc($global_settings['site_logo'] ?? 'assets/images/logo.png')) ?>" alt="Logo" style="max-height: 100px; border-radius: 6px;">
        </div>

        <div class="tinymce-content" style="font-size: 16px;">
            <!-- Langsung tarik data site_about dari global_settings -->
            <?= $global_settings['site_about'] ?? '<p style="text-align:center; color:#a0aec0;">Belum ada informasi profil lembaga.</p>' ?>
        </div>

    </div>
</main>
<?= $this->endSection() ?>