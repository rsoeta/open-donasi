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
        padding: 10px;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 14px;
    }

    /* Styling Tab Menu */
    .tab-container {
        display: flex;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 25px;
        gap: 5px;
    }

    .tab-btn {
        padding: 10px 20px;
        border: none;
        background: none;
        font-weight: bold;
        color: #718096;
        cursor: pointer;
        font-size: 15px;
        border-bottom: 3px solid transparent;
        transition: 0.2s;
    }

    .tab-btn.active {
        color: #2c7a7b;
        border-bottom-color: #2c7a7b;
    }

    .tab-content {
        display: none;
        animation: fadeIn 0.3s ease;
    }

    .tab-content.active {
        display: block;
    }

    .btn-save {
        background: #2c7a7b;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        font-size: 15px;
    }

    .btn-test {
        background: #4a5568;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        font-size: 13px;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }
</style>

<!-- Load TinyMCE dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>

<main style="max-width:850px; margin:40px auto; padding:0 20px;">

    <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <h2 style="color: #2c7a7b; margin-top: 0; margin-bottom: 25px;"><i class="bi bi-gear-fill"></i> Pengaturan Aplikasi</h2>

        <div class="tab-container">
            <button class="tab-btn <?= $active_tab === 'umum' ? 'active' : '' ?>" onclick="switchTab(event, 'tab-umum')"><i class="bi bi-globe"></i> Informasi Umum</button>
            <button class="tab-btn <?= $active_tab === 'whatsapp' ? 'active' : '' ?>" onclick="switchTab(event, 'tab-whatsapp')"><i class="bi bi-whatsapp"></i> WhatsApp Gateway</button>
        </div>

        <div id="tab-umum" class="tab-content <?= $active_tab === 'umum' ? 'active' : '' ?>">
            <form action="<?= base_url('admin/pengaturan/save') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="tab" value="umum">

                <div class="form-group">
                    <label>Nama Situs / Organisasi</label>
                    <input type="text" name="site_name" class="form-control" value="<?= esc($settings['site_name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Kontak / Email / No.HP Lembaga</label>
                    <input type="text" name="site_contact" class="form-control" value="<?= esc($settings['site_contact'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Informasi Rekening Bank (Tampil di Form Donatur)</label>
                    <input type="text" name="site_bank" class="form-control" value="<?= esc($settings['site_bank'] ?? '') ?>" placeholder="Contoh: Bank Mandiri - 123456 a/n Yayasan" required>
                </div>

                <div class="form-group">
                    <label>Nama Pemilik / Ketua Yayasan</label>
                    <input type="text" name="site_owner" class="form-control" value="<?= esc($settings['site_owner'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Kota / Kabupaten Asal</label>
                    <input type="text" name="site_city" class="form-control" value="<?= esc($settings['site_city'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Logo Aplikasi Berjalan</label>
                    <img id="logo_preview" src="<?= base_url($settings['site_logo'] ?? 'assets/images/logo.png') ?>" style="max-width:180px; height:auto; display:block; margin-bottom:12px; border:1px solid #cbd5e0; padding:5px; border-radius:6px;">
                    <input type="file" name="site_logo" id="logo_input" class="form-control" accept="image/*">
                    <small style="color:#718096; display:block; margin-top:4px;">*Biarkan kosong jika tidak ingin mengganti logo.</small>
                </div>

                <!-- Input Tentang Kami menggunakan TinyMCE -->
                <div class="form-group">
                    <label>Tentang Lembaga / Organisasi</label>
                    <textarea name="site_about" id="site_about" class="form-control"><?= $settings['site_about'] ?? '' ?></textarea>
                    <small style="color: #718096; display:block; margin-top:4px;">*Ceritakan visi, misi, dan profil singkat lembaga di sini. Anda bisa mengatur format teks dengan alat di atas.</small>
                </div>

                <div style="text-align: right; margin-top: 30px;">
                    <button type="submit" class="btn-save">Simpan Perubahan Umum</button>
                </div>
            </form>
        </div>

        <div id="tab-whatsapp" class="tab-content <?= $active_tab === 'whatsapp' ? 'active' : '' ?>">
            <form action="<?= base_url('admin/pengaturan/save') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="tab" value="whatsapp">

                <div class="form-group">
                    <label>Pilih Vendor WhatsApp Gateway</label>
                    <select name="wa_vendor" id="wa_vendor_select" class="form-control" onchange="toggleWaFields()">
                        <option value="alatwa" <?= ($settings['wa_vendor'] ?? '') === 'alatwa' ? 'selected' : '' ?>>AlatWA (alatwa.com)</option>
                        <option value="fonnte" <?= ($settings['wa_vendor'] ?? '') === 'fonnte' ? 'selected' : '' ?>>Fonnte (fonnte.com)</option>
                        <option value="waha" <?= ($settings['wa_vendor'] ?? '') === 'waha' ? 'selected' : '' ?>>WAHA Plus Cloud (SumoPod)</option>
                    </select>
                </div>

                <div id="waha_special_fields" style="display:none; background:#f8fafc; padding:15px; border-radius:8px; border:1px solid #e2e8f0; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Endpoint URL WAHA (SumoPod)</label>
                        <input type="text" name="wa_api_url" class="form-control" value="<?= esc($settings['wa_api_url'] ?? '') ?>" placeholder="Contoh: https://waha-xxxx.sumopod.my.id">
                        <small style="color:#718096;">*Masukkan URL lengkap tanpa garis miring di akhir.</small>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Nama Session WAHA</label>
                        <input type="text" name="wa_session" class="form-control" value="<?= esc($settings['wa_session'] ?? 'default') ?>" placeholder="Contoh: default, atau session1">
                        <small style="color:#718096;">*Sesuaikan dengan nama session yang aktif di dashboard WAHA SumoPod.</small>
                    </div>
                </div>

                <div class="form-group">
                    <label>API Key / Token Gateway</label>
                    <input type="text" name="wa_api_key" class="form-control" value="<?= esc($settings['wa_api_key'] ?? '') ?>" placeholder="Masukkan API token gateway Anda">
                </div>

                <div class="form-group">
                    <label>Device ID / Server ID (Jika ada)</label>
                    <input type="text" name="wa_device_id" class="form-control" value="<?= esc($settings['wa_device_id'] ?? '') ?>" placeholder="Masukkan nomor device ID">
                </div>

                <div class="form-group">
                    <label>Nomor WhatsApp Admin (Notifikasi Masuk)</label>
                    <input type="text" name="wa_admin_number" class="form-control" value="<?= esc($settings['wa_admin_number'] ?? '') ?>" placeholder="Contoh: 08123456789">
                </div>

                <div class="form-group">
                    <label>Template WA: Donasi Baru Diterima Sistem</label>
                    <table_code><textarea name="wa_msg_received" class="form-control" rows="3"><?= esc($settings['wa_msg_received'] ?? '') ?></textarea></table_code>
                </div>

                <div class="form-group">
                    <label>Template WA: Donasi Sukses Terverifikasi (Diterima)</label>
                    <table_code><textarea name="wa_msg_approved" class="form-control" rows="3"><?= esc($settings['wa_msg_approved'] ?? '') ?></textarea></table_code>
                </div>

                <div class="form-group">
                    <label>Template WA: Donasi Ditolak / Tidak Valid</label>
                    <table_code><textarea name="wa_msg_rejected" class="form-control" rows="3"><?= esc($settings['wa_msg_rejected'] ?? '') ?></textarea></table_code>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:30px; flex-wrap:wrap; gap:15px;">
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input type="text" id="test_phone" placeholder="No WA Uji (Contoh: 081x)" style="padding:9px; border:1px solid #cbd5e0; border-radius:6px; font-size:13px;">
                        <button type="button" onclick="runTestWa()" id="btn_test" class="btn-test">🔍 Kirim Pesan Uji</button>
                    </div>
                    <button type="submit" class="btn-save">Simpan Konfigurasi WA</button>
                </div>
            </form>
        </div>

    </div>
</main>

<script>
    // Inisialisasi TinyMCE untuk textarea site_about
    tinymce.init({
        selector: '#site_about',
        plugins: 'lists link image preview',
        toolbar: 'undo redo | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link',
        menubar: false,
        height: 300
    });

    // Fungsi Tab Kontrol
    function switchTab(evt, tabId) {
        let i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].classList.remove("active");
        }
        tablinks = document.getElementsByClassName("tab-btn");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }
        document.getElementById(tabId).classList.add("active");
        evt.currentTarget.classList.add("active");
    }

    // Instant Preview Logo Baru
    const logoInput = document.getElementById('logo_input');
    const logoPreview = document.getElementById('logo_preview');
    if (logoInput) {
        logoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    logoPreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Fungsi AJAX Fetch Uji Pesan WhatsApp
    function runTestWa() {
        const phone = document.getElementById('test_phone').value.trim();
        const btn = document.getElementById('btn_test');

        if (!phone) {
            Swal.fire('Peringatan', 'Masukkan nomor HP tujuan uji coba terlebih dahulu.', 'warning');
            return;
        }

        btn.disabled = true;
        btn.innerText = "Mengirim...";

        fetch('<?= base_url('admin/pengaturan/test-wa') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    number: phone
                })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = "🔍 Kirim Pesan Uji";

                Swal.fire({
                    icon: data.success ? 'success' : 'error',
                    title: data.success ? 'Uji Coba Berhasil' : 'Uji Coba Gagal',
                    text: data.message,
                    confirmButtonColor: data.success ? '#2c7a7b' : '#e53e3e'
                });
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerText = "🔍 Kirim Pesan Uji";
                Swal.fire('Error', 'Gagal memproses pengujian sistem API.', 'error');
            });
    }

    // Flashdata Notifikasi SweetAlert2 otomatis bawaan global layout murni
    <?php if (session()->getFlashdata('success')) : ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= session()->getFlashdata('success') ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php endif; ?>

    function toggleWaFields() {
        const vendor = document.getElementById('wa_vendor_select').value;
        const wahaFields = document.getElementById('waha_special_fields');

        if (vendor === 'waha') {
            wahaFields.style.display = 'block';
        } else {
            wahaFields.style.display = 'none';
        }
    }

    // Jalankan sekali saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        toggleWaFields();
    });
</script>
<?= $this->endSection() ?>