<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        box-sizing: border-box;
    }

    .btn-submit {
        background: #d69e2e;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-back {
        background: #718096;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .items-table th,
    .items-table td {
        padding: 8px;
        border: 1px solid #e2e8f0;
        text-align: left;
    }
</style>

<script src="<?= base_url('assets/js/tinymce/tinymce.min.js') ?>"></script>
<script>
    tinymce.init({
        selector: '#deskripsi',
        height: 400,
        menubar: false,
        plugins: 'lists link image table',
        toolbar: 'bold italic | bullist numlist | link image table',
        images_upload_url: '<?= base_url('admin/donasi/uploadImage') ?>',
        automatic_uploads: true,
        file_picker_types: 'image'
    });
</script>

<main style="max-width:800px; margin:40px auto; padding:0 20px;">
    <div style="background:white; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <h2 style="color: #2c7a7b; margin-top: 0; text-align: center;">Edit Artikel Donasi</h2>

        <form action="<?= base_url('admin/donasi/update/' . $donasi['id']) ?>" method="POST" enctype="multipart/form-data" id="formEdit">
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Judul Donasi</label>
                <input type="text" name="judul" class="form-control" value="<?= esc($donasi['judul']) ?>" required>
            </div>

            <div class="form-group">
                <label>Gambar Utama</label>

                <?php if (!empty($donasi['gambar'])): ?>
                    <img id="image_preview" src="<?= base_url('uploads/' . esc($donasi['gambar'])) ?>" style="width:200px; display:block; margin-bottom:15px; border-radius:8px; border: 1px solid #cbd5e0; padding: 5px;">
                <?php else: ?>
                    <img id="image_preview" src="#" alt="Preview" style="display:none; width:200px; margin-bottom:15px; border-radius:8px; border: 1px solid #cbd5e0; padding: 5px;">
                <?php endif; ?>

                <input type="file" name="gambar" id="gambar_input" class="form-control" accept="image/*">
                <small style="color:#718096;">*Biarkan kosong jika tidak ingin mengubah gambar.</small>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control"><?= esc($donasi['deskripsi']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Target Donasi (Rp)</label>
                <input type="text" id="target_donasi" name="target_donasi" class="form-control" value="<?= number_format($donasi['target_donasi'], 0, ',', '.') ?>" inputmode="numeric" oninput="formatRibuan(this)">
            </div>

            <div class="form-group">
                <label>Status Program</label>
                <select name="status" class="form-control">
                    <option value="aktif" <?= $donasi['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="ditutup" <?= $donasi['status'] === 'ditutup' ? 'selected' : '' ?>>Ditutup</option>
                </select>
            </div>

            <div class="form-group">
                <label style="cursor: pointer; display: inline-block;">
                    <input type="checkbox" name="accepts_goods" id="accepts_goods" value="1" <?= $donasi['accepts_goods'] ? 'checked' : '' ?>>
                    Program ini menerima donasi barang/material
                </label>
            </div>

            <div id="goods_area" style="display:<?= $donasi['accepts_goods'] ? 'block' : 'none' ?>; background:#f8fafc; padding:15px; border-radius:6px; border:1px solid #e2e8f0;">
                <div class="form-group">
                    <label>Catatan Instruksi Barang</label>
                    <textarea name="goods_note" class="form-control" rows="2"><?= esc($donasi['goods_note']) ?></textarea>
                </div>
                <hr style="border:0; border-top:1px solid #cbd5e0; margin:15px 0;">
                <h4 style="margin-top:0;">Daftar Barang Dibutuhkan</h4>
                <div style="display:flex; gap:10px; margin-bottom:10px;">
                    <input type="text" id="new_item_name" class="form-control" placeholder="Nama barang">
                    <input type="text" id="new_item_unit" class="form-control" placeholder="Satuan" style="width:150px;">
                    <button type="button" onclick="addItem()" class="btn-submit" style="background:#4a5568; padding:8px 15px;">Tambah</button>
                </div>
                <div id="items_list"></div>
                <input type="hidden" name="items_json" id="items_json">
            </div>

            <div style="margin-top: 30px; display:flex; justify-content:space-between;">
                <a href="<?= base_url('admin/donasi') ?>" class="btn-back">Batal</a>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</main>

<script>
    function formatRibuan(input) {
        let angka = input.value.replace(/\D/g, '');
        input.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    document.getElementById('accepts_goods').addEventListener('change', function() {
        document.getElementById('goods_area').style.display = this.checked ? 'block' : 'none';
    });

    // Masukkan data items lama dari PHP ke dalam array Javascript
    let items = <?= json_encode(array_map(function ($i) {
                    return ['name' => $i['name'], 'unit' => $i['unit']];
                }, $items)) ?>;

    function renderItems() {
        const wrap = document.getElementById('items_list');
        if (items.length === 0) {
            wrap.innerHTML = '<em style="color:#718096; font-size:14px;">Belum ada barang ditambahkan.</em>';
        } else {
            let html = '<table class="items-table"><thead><tr style="background:#edf2f7;"><th>Nama Barang</th><th>Satuan</th><th width="80">Aksi</th></tr></thead><tbody>';
            items.forEach((it, idx) => {
                html += `<tr><td>${it.name}</td><td>${it.unit}</td><td><button type="button" onclick="removeItem(${idx})" style="background:#e53e3e; color:white; border:none; padding:4px 8px; border-radius:4px; cursor:pointer;">Hapus</button></td></tr>`;
            });
            html += '</tbody></table>';
            wrap.innerHTML = html;
        }
        document.getElementById('items_json').value = JSON.stringify(items);
    }

    function addItem() {
        const name = document.getElementById('new_item_name').value.trim();
        const unit = document.getElementById('new_item_unit').value.trim() || 'pcs';
        if (!name) {
            Swal.fire('Peringatan', 'Nama barang tidak boleh kosong', 'warning');
            return;
        }
        items.push({
            name,
            unit
        });
        document.getElementById('new_item_name').value = '';
        document.getElementById('new_item_unit').value = '';
        renderItems();
    }

    function removeItem(idx) {
        items.splice(idx, 1);
        renderItems();
    }

    // ... kode script formatRibuan, accepts_goods, items, renderItems, dll ...

    renderItems();

    // --- BAGIAN BARU: JAVASCRIPT IMAGE PREVIEW (EDIT) ---
    const gambarInput = document.getElementById('gambar_input');
    const imagePreview = document.getElementById('image_preview');

    gambarInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            // Validasi sederhana: pastikan yang dipilih adalah gambar
            if (!file.type.startsWith('image/')) {
                Swal.fire('Error', 'File yang dipilih harus berupa gambar!', 'error');
                this.value = ''; // Reset input
                // Jika input direset, tampilkan kembali gambar asli/lama (jika ada)
                <?php if (!empty($donasi['gambar'])): ?>
                    imagePreview.src = '<?= base_url('uploads/' . esc($donasi['gambar'])) ?>';
                    imagePreview.style.display = 'block';
                <?php else: ?>
                    imagePreview.style.display = 'none';
                <?php endif; ?>
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                // Ganti sumber gambar (lama/baru) dengan hasil bacaan file baru
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            // Jika batal pilih, kembalikan ke gambar asli (jika ada)
            <?php if (!empty($donasi['gambar'])): ?>
                imagePreview.src = '<?= base_url('uploads/' . esc($donasi['gambar'])) ?>';
                imagePreview.style.display = 'block';
            <?php else: ?>
                imagePreview.src = '#';
                imagePreview.style.display = 'none';
            <?php endif; ?>
        }
    });
    // ---------------------------------------------------

    document.getElementById('formEdit').addEventListener('submit', function() {
        const t = document.getElementById('target_donasi');
        if (t) t.value = t.value.replace(/\./g, '');
    });
</script>
<?= $this->endSection() ?>