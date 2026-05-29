<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<main style="max-width:800px; margin:40px auto; padding:0 20px;">
    <div class="detail-card" style="background:white; padding:30px; border-radius:8px; box-shadow:0 4px 8px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <h2><?= esc($detail['judul']) ?></h2>

        <div style="text-align:center; margin:20px 0;">
            <img src="<?= base_url('uploads/' . esc($detail['gambar'])) ?>" alt="<?= esc($detail['judul']) ?>" style="max-width:100%; height:auto; border-radius:8px;">
        </div>

        <?php
        $total  = (float) $detail['total_terkumpul'];
        $target = (float) $detail['target_donasi'];
        $persen = ($target > 0) ? min(100, round(($total / $target) * 100)) : 0;
        ?>
        <div style="background:#edf2f7; padding:15px; border-radius:6px; margin-bottom:20px;">
            <p style="margin:0 0 8px 0;"><strong>Terkumpul:</strong> Rp <?= number_format($total, 0, ',', '.') ?> / Target Rp <?= number_format($target, 0, ',', '.') ?></p>
            <div style="background:#e2e8f0; border-radius:10px; height:12px; width:100%; overflow:hidden;">
                <div style="background:#2c7a7b; width:<?= $persen ?>%; height:100%;"></div>
            </div>
            <p style="margin:8px 0 0 0; text-align:right; font-size:14px; font-weight:bold; color:#2c7a7b;"><?= $persen ?>% Tercapai</p>
        </div>

        <div class="deskripsi" style="line-height:1.6; margin-bottom:40px;">
            <?= $detail['deskripsi'] // Raw output karena isi TinyMCE mengandung HTML dan sudah bersih di database 
            ?>
        </div>

        <hr style="border:0; border-top:1px solid #e2e8f0; margin:40px 0;">

        <h3 style="margin-bottom:20px;"><i class="bi bi-heart-fill" style="color:#e53e3e;"></i> Form Donasi</h3>

        <form action="<?= base_url('donasi/submit/' . $detail['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id_donasi" value="<?= esc($detail['id']) ?>">

            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Nama Donatur <span style="color:red;">*</span></label>
                <input type="text" name="nama_donatur" value="<?= old('nama_donatur') ?>" required style="width:100%; padding:10px; border:1px solid #cbd5e0; border-radius:6px; box-sizing:border-box;">
            </div>

            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">No. WhatsApp (Opsional)</label>
                <input type="text" name="wa" id="wa_input" value="<?= old('wa') ?>" placeholder="Contoh: 6281234567xx" style="width:100%; padding:10px; border:1px solid #cbd5e0; border-radius:6px; box-sizing:border-box;" onblur="formatWA(this)">
                <small style="color:#718096; display:block; margin-top:5px;">*Gunakan kode negara. Jika Anda mengetik 08, otomatis akan diubah menjadi awalan 62.</small>
            </div>

            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Nominal Donasi (Rp) <span style="color:red;">*</span></label>
                <input type="text" id="jumlah_tampil" value="<?= old('jumlah') ?>" required style="width:100%; padding:10px; border:1px solid #cbd5e0; border-radius:6px; box-sizing:border-box;" placeholder="Masukkan angka saja, contoh: 100.000" inputmode="numeric" oninput="formatRibuanDisplay(this)">
                <input type="hidden" name="jumlah" id="jumlah_real" value="<?= old('jumlah') ?>">
            </div>

            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Pesan / Doa Mulia (Opsional)</label>
                <textarea name="catatan" style="width:100%; padding:10px; border:1px solid #cbd5e0; border-radius:6px; box-sizing:border-box; height:80px;" placeholder="Tulis doa atau pesan Anda..."><?= old('catatan') ?></textarea>
            </div>

            <div style="margin-bottom:25px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Upload Bukti Transfer <span style="color:red;">*</span></label>

                <img id="preview_bukti" src="#" alt="Preview" style="display:none; max-width:100%; height:auto; max-height:250px; border-radius:8px; margin-bottom:10px; border:1px solid #cbd5e0; padding:5px;">

                <input type="file" name="bukti" id="bukti_input" accept="image/*" required style="width:100%; padding:5px 0;">
                <small style="color:#718096; display:block; margin-top:5px;">Format gambar: JPG, JPEG, PNG (Maks. 2MB). Silakan transfer ke rekening: <strong><?= esc($site_bank) ?></strong></small>
            </div>

            <button type="submit" style="width:100%; padding:12px; background:#2c7a7b; color:white; border:0; border-radius:6px; font-weight:bold; cursor:pointer; font-size:16px;">
                Kirim Konfirmasi Donasi
            </button>
        </form>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (session()->getFlashdata('success')) : ?>
            Swal.fire({
                icon: 'success',
                title: 'Terima Kasih',
                text: '<?= session()->getFlashdata('success') ?>',
                confirmButtonColor: '#2c7a7b'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            Swal.fire({
                icon: 'error',
                title: 'Peringatan',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: '#2c7a7b'
            });
        <?php endif; ?>
    });

    // Auto Convert nomor 0 menjadi 62
    function formatWA(input) {
        let val = input.value.replace(/\D/g, ''); // Hapus karakter selain angka
        if (val.startsWith('0')) {
            val = '62' + val.substring(1);
        }
        input.value = val;
    }

    // Format Ribuan Realtime
    function formatRibuanDisplay(input) {
        let angka = input.value.replace(/\D/g, ''); // Hapus semua selain angka
        // Simpan angka asli murni ke input hidden untuk dikirim ke database
        document.getElementById('jumlah_real').value = angka;
        // Tampilkan dengan format titik ke user
        input.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Preview Gambar Bukti
    document.getElementById('bukti_input').addEventListener('change', function() {
        const file = this.files[0];
        const preview = document.getElementById('preview_bukti');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            preview.src = '#';
            preview.style.display = 'none';
        }
    });
</script>
<?= $this->endSection() ?>