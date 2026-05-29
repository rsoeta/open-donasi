<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<main style="max-width:1100px;margin:40px auto;padding:0 20px;">
    <h2 style="text-align:center;margin-bottom:30px;">Daftar Program Donasi</h2>

    <?php if (!empty($donasi) && is_array($donasi)): ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;">
            <?php foreach ($donasi as $row): ?>
                <?php
                $total  = (float) $row['total_terkumpul'];
                $target = (float) $row['target_donasi'];
                $persen = ($target > 0) ? min(100, round(($total / $target) * 100)) : 0;
                ?>
                <div class="article-card">
                    <div class="image-container">
                        <img src="<?= base_url('uploads/' . esc($row['gambar'])) ?>" alt="<?= esc($row['judul']) ?>">
                        <div class="donasi-overlay">
                            💰 Terkumpul: Rp <?= number_format($total, 0, ',', '.') ?><br>
                            🎯 <?= $persen ?>% dari target
                        </div>
                    </div>
                    <div class="content">
                        <h3><?= esc($row['judul']) ?></h3>
                        <p><?= word_limiter(strip_tags($row['deskripsi']), 15) ?></p>
                        <div style="text-align:right;">
                            <a href="<?= base_url('donasi/' . $row['id']) ?>" class="btn-add">
                                Donasi Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="text-align:center;color:#666;">Belum ada program donasi yang aktif saat ini.</p>
    <?php endif; ?>
</main>
<?= $this->endSection() ?>