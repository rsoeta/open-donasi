<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<main style="max-width:400px; margin:60px auto; padding:0 20px;">
    <div style="background:white; padding:30px; border-radius:8px; box-shadow:0 4px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <h2 style="text-align:center; margin-bottom:20px;">Login Admin</h2>

        <form action="<?= base_url('auth/process') ?>" method="post">
            <?= csrf_field() ?>

            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Email</label>
                <input type="email" name="email" required style="width:100%; padding:10px; border:1px solid #cbd5e0; border-radius:6px; box-sizing:border-box;" placeholder="admin@email.com">
            </div>

            <div style="margin-bottom:25px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Password</label>
                <input type="password" name="password" required style="width:100%; padding:10px; border:1px solid #cbd5e0; border-radius:6px; box-sizing:border-box;" placeholder="••••••••">
            </div>

            <?php if (env('TURNSTILE_ENABLED')) : ?>
                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                <div class="cf-turnstile" data-sitekey="0x4AAAAAADX87Y_Yy3dM9-LI" style="margin-bottom: 15px;"></div>
            <?php endif; ?>

            <button type="submit" style="width:100%; padding:12px; background:#2c7a7b; color:white; border:0; border-radius:6px; font-weight:bold; cursor:pointer; font-size:16px;">
                Masuk
            </button>
        </form>
    </div>
</main>
<?= $this->endSection() ?>