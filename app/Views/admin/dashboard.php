<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    /* Styling khusus untuk kartu menu admin */
    .menu-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        text-align: center;
        padding: 25px 20px;
        transition: all 0.3s ease;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .menu-card h3 {
        color: #2c7a7b;
        margin-top: 0;
        margin-bottom: 10px;
    }

    .menu-card p {
        color: #555;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .btn-admin {
        display: inline-block;
        padding: 8px 16px;
        background: #2c7a7b;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        border: none;
        cursor: pointer;
        font-size: 15px;
    }

    .btn-admin:hover {
        background: #205f5f;
        color: white;
    }
</style>

<main style="max-width:1000px; margin:40px auto; padding:0 20px;">

    <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; text-align: center;">
        <h2 style="color: #2c7a7b; margin-top: 0; margin-bottom: 10px;">Selamat Datang, <?= esc($admin_email) ?></h2>
        <p style="color: #718096; font-size: 16px; margin: 0;">Anda berada di panel kendali utama administrator.</p>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px;">

        <div class="menu-card">
            <h3><i class="bi bi-box2-heart"></i> Data Donasi</h3>
            <p>Kelola daftar program donasi.</p>
            <a href="<?= base_url('admin/donasi') ?>" class="btn-admin">Buka</a>
            <br><br>
            <a href="<?= base_url('admin/donasi/konfirmasi') ?>" style="display:inline-block; margin-top:8px; background:#d69e2e; color:white; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:14px;">
                Konfirmasi Donasi <?= $pending_count > 0 ? '(' . $pending_count . ')' : '' ?>
            </a>
        </div>

        <div class="menu-card">
            <h3><i class="bi bi-file-earmark-bar-graph"></i> Laporan</h3>
            <p>Lihat rekap data dan statistik donasi.</p>
            <a href="<?= base_url('admin/laporan') ?>" class="btn-admin">Buka</a>
            <br><br>
            <a href="<?= base_url('admin/transaksi/add') ?>" class="btn-admin" style="margin-top:8px; font-size:14px; padding:6px 12px;">
                + Tambah Transaksi Manual
            </a>
        </div>

        <div class="menu-card">
            <h3><i class="bi bi-tags"></i> Kelola Harga Barang</h3>
            <p>Atur harga per unit barang donasi.</p>
            <a href="<?= base_url('admin/items') ?>" class="btn-admin">Kelola Barang</a>
        </div>

        <div class="menu-card">
            <h3><i class="bi bi-gear"></i> Pengaturan</h3>
            <p>Ubah informasi web admin.</p>
            <a href="<?= base_url('admin/pengaturan') ?>" class="btn-admin">Buka</a>
        </div>

        <div class="menu-card" style="border-color: #feb2b2; background: #fff5f5;">
            <h3 style="color: #e53e3e;"><i class="bi bi-box-arrow-right"></i> Keluar Sistem</h3>
            <p>Akhiri sesi kerja Anda dengan aman.</p>
            <button onclick="confirmLogout()" class="btn-admin" style="background:#e53e3e; margin-top: 5px;">Logout Sekarang</button>
        </div>

    </div>
</main>

<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Sesi admin Anda akan diakhiri.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e53e3e',
            cancelButtonColor: '#718096',
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('logout') ?>';
            }
        })
    }
</script>
<?= $this->endSection() ?>