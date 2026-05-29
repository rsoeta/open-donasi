<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .table th,
    .table td {
        padding: 12px;
        border-bottom: 1px solid #edf2f7;
        vertical-align: middle;
    }

    .table th {
        background: #2c7a7b;
        color: white;
        font-weight: 600;
    }

    /* Batasi teks catatan doa agar tidak merusak kolom */
    .text-truncate-custom {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Button Action styling */
    .btn-action-verify {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 6px;
        border: none;
        color: white;
        cursor: pointer;
        font-size: 15px;
        transition: 0.2s;
        text-decoration: none;
    }

    .btn-verify-success {
        background: #38a169;
    }

    .btn-verify-danger {
        background: #e53e3e;
    }

    .btn-verify-info {
        background: #3182ce;
    }

    .btn-action-verify:hover {
        transform: scale(1.08);
        opacity: 0.9;
    }

    /* CSS Responsive khusus untuk smartphone */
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
            background: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .table td {
            text-align: right;
            padding: 10px 15px 10px 45%;
            position: relative;
            border-bottom: 1px solid #edf2f7;
            min-height: 40px;
        }

        .table td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            width: 40%;
            text-align: left;
            font-weight: bold;
            color: #4a5568;
            font-size: 13px;
        }

        .table td:last-child {
            background: #f8fafc;
            border-bottom: 0;
            text-align: center;
            padding: 12px;
        }

        .table td:last-child::before {
            display: none;
        }

        .text-truncate-custom {
            max-width: 100%;
            text-align: right;
            display: inline-block;
        }
    }

    /* Modal Pop-up Bukti Gambar */
    .modal-bukti {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        align-items: center;
        justify-content: center;
        padding: 20px;
        box-sizing: border-box;
    }

    .modal-content-bukti {
        background: white;
        padding: 15px;
        border-radius: 10px;
        max-width: 400px;
        width: 100%;
        box-sizing: border-box;
        position: relative;
        text-align: center;
    }
</style>

<main style="max-width:1100px; margin:40px auto; padding:0 20px;">
    <div style="background:white; padding:25px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <h2 style="color: #2c7a7b; margin-top:0; margin-bottom:20px;"><i class="bi bi-card-checklist"></i> Verifikasi Donasi Pending</h2>

        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Donatur</th>
                        <th>Program Tujuan</th>
                        <th>Nominal</th>
                        <th>Catatan/Pesan</th>
                        <th width="10%">Status</th>
                        <th width="15%" style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($pending as $row): ?>
                        <tr>
                            <td data-label="No"><?= $no++ ?></td>
                            <td data-label="Donatur">
                                <strong><?= esc($row['nama_donatur']) ?></strong><br>
                                <small style="color:#718096;"><?= esc($row['wa']) ?></small>
                            </td>
                            <td data-label="Program"><?= esc($row['nama_program']) ?></td>
                            <td data-label="Nominal" style="font-weight:bold; color:#2c7a7b;">Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                            <td data-label="Catatan" class="text-truncate-custom" title="<?= esc($row['catatan']) ?>"><?= esc($row['catatan']) ?: '-' ?></td>
                            <td data-label="Status">
                                <?php if ($row['status'] === 'menunggu'): ?>
                                    <span style="color:#d69e2e; font-weight:bold;">Menunggu</span>
                                <?php elseif ($row['status'] === 'diterima'): ?>
                                    <span style="color:#38a169; font-weight:bold;">Diterima</span>
                                <?php else: ?>
                                    <span style="color:#e53e3e; font-weight:bold;">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Aksi" style="text-align:center;">
                                <div style="display:flex; gap:6px; justify-content:center;">
                                    <button onclick="previewBukti('<?= base_url('uploads/bukti/' . esc($row['bukti'])) ?>')" class="btn-api btn-action-verify btn-verify-info" title="Lihat Bukti Transfer">
                                        <i class="bi bi-image"></i>
                                    </button>

                                    <?php if ($row['status'] === 'menunggu'): ?>
                                        <button onclick="verifikasiDonasi(<?= $row['id'] ?>, 'terima')" class="btn-api btn-action-verify btn-verify-success" title="Terima & Kirim WA">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                        <button onclick="verifikasiDonasi(<?= $row['id'] ?>, 'tolak')" class="btn-api btn-action-verify btn-verify-danger" title="Tolak Donasi">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pending)): ?>
                        <tr>
                            <td colspan="7" style="text-align:center; color:#cbd5e0; padding:25px; font-style:italic;">Belum ada riwayat konfirmasi donasi pending masuk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div id="modalBukti" class="modal-bukti" onclick="closePreview()">
    <div class="modal-content-bukti" onclick="event.stopPropagation()">
        <h4 style="margin-top:0; color:#2c7a7b; margin-bottom:15px;">Bukti Pembayaran</h4>
        <img id="img_target" src="" style="width:100%; height:auto; max-height:400px; object-fit:contain; border-radius:6px; margin-bottom:15px;">
        <button onclick="closePreview()" style="background:#4a5568; color:white; border:none; padding:8px 20px; border-radius:5px; cursor:pointer; font-weight:bold;">Tutup</button>
    </div>
</div>

<script>
    function previewBukti(url) {
        document.getElementById('img_target').src = url;
        document.getElementById('modalBukti').style.display = 'flex';
    }

    function closePreview() {
        document.getElementById('modalBukti').style.display = 'none';
    }

    // Fungsi Verifikasi AJAX terintegrasi dengan filter SweetAlert2 Mobile
    function verifikasiDonasi(id, aksi) {
        let kataJudul = (aksi === 'terima') ? 'Terima Donasi Ini?' : 'Tolak Donasi Ini?';
        let kataTeks = (aksi === 'terima') ? 'Sistem akan memindahkan dana ke laporan resmi dan memicu pesan WhatsApp sukses.' : 'Status konfirmasi donatur ini akan disetel menjadi ditolak.';
        let warnaTombol = (aksi === 'terima') ? '#38a169' : '#e53e3e';

        Swal.fire({
            title: kataJudul,
            text: kataTeks,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: warnaTombol,
            cancelButtonColor: '#718096',
            confirmButtonText: (aksi === 'terima') ? 'Ya, Terima!' : 'Ya, Tolak'
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading screen sementara proses cURL berjalan di background
                Swal.fire({
                    title: 'Memproses data...',
                    text: 'Mohon tunggu sejenak, sistem sedang menghubungi WhatsApp Gateway.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch('<?= base_url('admin/donasi/verifikasi/') ?>' + id + '/' + aksi, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        Swal.close();
                        if (data.success) {
                            Swal.fire({
                                    icon: 'success',
                                    title: 'Selesai!',
                                    text: data.message,
                                    showConfirmButton: false,
                                    timer: 1800
                                })
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Gagal', data.message, 'error');
                        }
                    })
                    .catch(err => {
                        Swal.close();
                        Swal.fire('Error', 'Gagal memproses permintaan ke server lokal.', 'error');
                    });
            }
        });
    }
</script>
<?= $this->endSection() ?>