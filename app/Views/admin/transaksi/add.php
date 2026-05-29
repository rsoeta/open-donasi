<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        color: #2d3748;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 14px;
    }

    .btn-submit {
        background: #2c7a7b;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        font-size: 15px;
        width: 100%;
        transition: 0.2s;
    }

    .btn-submit:hover {
        background: #235f5f;
    }

    .btn-back {
        display: inline-block;
        background: #e2e8f0;
        color: #4a5568;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 20px;
    }
</style>

<main style="max-width:700px; margin:40px auto; padding:0 20px;">

    <a href="<?= base_url('admin/dashboard') ?>" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>

    <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <h2 style="color: #2c7a7b; margin-top: 0; margin-bottom: 25px; text-align: center;"><i class="bi bi-wallet2"></i> Tambah Transaksi Manual</h2>

        <form action="<?= base_url('admin/transaksi/store') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Pilih Program Donasi <span style="color:red;">*</span></label>
                <select name="id_donasi" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Program Tujuan --</option>
                    <?php foreach ($program as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= esc($p['judul']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Donatur <span style="color:red;">*</span></label>
                <input type="text" name="nama_donatur" class="form-control" required placeholder="Contoh: Hamba Allah / Bapak Budi">
            </div>

            <div class="form-group">
                <label>Nominal (Rp) <span style="color:red;">*</span></label>
                <input type="text" id="jumlah_tampil" class="form-control" required placeholder="Contoh: 500.000" inputmode="numeric" oninput="formatRibuanDisplay(this)">
                <input type="hidden" name="jumlah" id="jumlah_real">
            </div>

            <div class="form-group">
                <label>Metode Pembayaran <span style="color:red;">*</span></label>
                <select name="metode" class="form-control" required>
                    <option value="cash">Tunai (Cash)</option>
                    <option value="transfer">Transfer Bank Lagsung</option>
                    <option value="qris">Scan QRIS</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Transaksi <span style="color:red;">*</span></label>
                <input type="datetime-local" name="tanggal_transaksi" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn-submit"><i class="bi bi-floppy"></i> Simpan Transaksi</button>
            </div>
        </form>
    </div>
</main>

<script>
    // Format Ribuan Realtime
    function formatRibuanDisplay(input) {
        let angka = input.value.replace(/\D/g, ''); // Hapus semua selain angka
        document.getElementById('jumlah_real').value = angka; // Simpan ke hidden input
        input.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); // Format dengan titik
    }

    // Tangkap error jika ada kegagalan validasi dari server
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (session()->getFlashdata('error')) : ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: '#e53e3e'
            });
        <?php endif; ?>
    });
</script>
<?= $this->endSection() ?>