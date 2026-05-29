<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* Desain Dasar Tabel */
    .table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .table th,
    .table td {
        padding: 15px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #eee;
    }

    .table th {
        background: #2c7a7b;
        color: white;
        font-weight: 600;
    }

    /* Input Harga & Tombol Simpan */
    .input-harga {
        width: 100%;
        max-width: 150px;
        padding: 8px 10px;
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        text-align: right;
    }

    .btn-save {
        background: #3182ce;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-save:hover {
        background: #2b6cb0;
        transform: scale(1.05);
    }

    /* Mode Mobile (Card View) */
    @media (max-width: 768px) {
        .table thead {
            display: none;
        }

        .table,
        .table tbody,
        .table tr,
        .table td {
            display: block;
            width: 100%;
            box-sizing: border-box;
        }

        .table tr {
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table td {
            text-align: right;
            padding: 12px 15px 12px 40%;
            position: relative;
            border-bottom: 1px solid #f1f5f9;
            min-height: 45px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .table td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            width: 35%;
            text-align: left;
            font-weight: bold;
            color: #4a5568;
            font-size: 13px;
        }

        .table td:last-child {
            background: #f8fafc;
            border-bottom: 0;
            justify-content: center;
            padding: 15px;
        }

        .table td:last-child::before {
            display: none;
        }

        .input-harga {
            max-width: 100%;
            width: 150px;
        }
    }
</style>

<main style="max-width:900px; margin:40px auto; padding:0 20px;">

    <div style="background:white; padding:25px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <h2 style="color: #2c7a7b; margin-top:0; margin-bottom:20px;"><i class="bi bi-tags"></i> Kelola Harga Barang (Material)</h2>
        <p style="color: #718096; font-size: 14px; margin-bottom: 25px;">Tentukan nilai harga per satuan untuk setiap barang agar sistem dapat mengkalkulasi nominal donasi material secara otomatis.</p>

        <div>
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Barang</th>
                        <th width="15%" style="text-align:center;">Satuan</th>
                        <th width="25%">Harga Per Unit (Rp)</th>
                        <th width="15%" style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($items as $row): ?>
                        <tr>
                            <td data-label="No"><?= $no++ ?></td>

                            <td data-label="Nama Barang">
                                <strong><?= esc($row['name']) ?></strong>
                            </td>

                            <td data-label="Satuan" style="text-align:center;">
                                <span style="background:#edf2f7; padding:4px 10px; border-radius:4px; font-size:13px; font-weight:bold; color:#4a5568;">
                                    <?= esc($row['unit']) ?>
                                </span>
                            </td>

                            <td data-label="Harga (Rp)">
                                <div style="display:flex; align-items:center; justify-content:flex-end; gap:8px;">
                                    <span style="font-weight:bold; color:#a0aec0;">Rp</span>
                                    <input type="text" id="harga_<?= $row['id'] ?>" class="input-harga" value="<?= number_format($row['harga_per_unit'], 0, ',', '.') ?>" inputmode="numeric" oninput="formatRibuan(this)">
                                </div>
                            </td>

                            <td data-label="Aksi" style="text-align:center;">
                                <button onclick="saveHarga(<?= $row['id'] ?>)" class="btn-save" title="Simpan Harga">
                                    <i class="bi bi-floppy"></i> Simpan
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($items)): ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding:30px; color:#a0aec0; font-style:italic;">
                                Belum ada data barang. Silakan tambahkan barang saat membuat Program Donasi baru.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
    // Format angka ribuan secara real-time saat mengetik
    function formatRibuan(input) {
        let angka = input.value.replace(/\D/g, '');
        input.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Fungsi AJAX untuk menyimpan harga ke server
    function saveHarga(id) {
        let hargaInput = document.getElementById('harga_' + id).value;

        if (hargaInput === "") {
            Swal.fire('Peringatan!', 'Nominal harga tidak boleh kosong.', 'warning');
            return;
        }

        fetch("<?= base_url('admin/items/update') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    id: id,
                    harga: hargaInput
                })
            })
            .then(res => res.json())
            .then(data => {
                // Memunculkan SweetAlert2 notifikasi sukses/gagal yang ukurannya sudah otomatis pas di mobile
                Swal.fire({
                    icon: data.success ? 'success' : 'error',
                    title: data.success ? 'Berhasil' : 'Gagal',
                    text: data.message,
                    showConfirmButton: false,
                    timer: 1500
                });
            })
            .catch(error => {
                Swal.fire('Error', 'Terjadi kesalahan pada server.', 'error');
            });
    }
</script>
<?= $this->endSection() ?>