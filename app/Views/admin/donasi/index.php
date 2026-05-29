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

    /* Mengatasi Judul Panjang agar tidak merusak layout */
    .td-judul {
        max-width: 280px;
        line-height: 1.5;
    }

    /* Merapikan Tombol Aksi menggunakan Flexbox agar selalu sejajar/rapi */
    .action-buttons {
        display: flex;
        gap: 6px;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Merapikan Tombol Aksi menggunakan Flexbox agar selalu sejajar/rapi */
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        /* Lebar dan tinggi dibuat sama agar presisi */
        height: 36px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 16px;
        /* Ukuran icon */
        border: none;
        cursor: pointer;
        color: white;
        transition: 0.2s;
    }

    .btn-edit {
        background: #d69e2e;
    }

    .btn-close {
        background: white;
        border: 1px solid #e53e3e;
        color: #e53e3e;
    }

    .btn-open {
        background: white;
        border: 1px solid #38a169;
        color: #38a169;
    }

    .btn-delete {
        background: #e53e3e;
    }

    .btn-action:hover {
        opacity: 0.8;
        transform: scale(1.05);
    }

    /* Tambahan efek membesar sedikit */

    .btn-edit {
        background: #d69e2e;
    }

    .btn-close {
        background: white;
        border: 1px solid #e53e3e;
        color: #e53e3e;
    }

    .btn-open {
        background: white;
        border: 1px solid #38a169;
        color: #38a169;
    }

    .btn-delete {
        background: #e53e3e;
    }

    .btn-action:hover {
        opacity: 0.8;
    }

    /* ========================================================= */
    /* MODE MOBILE: MENGUBAH TABEL MENJADI CARD (NO HORIZONTAL SCROLL) */
    /* ========================================================= */
    @media (max-width: 768px) {
        .table thead {
            display: none;
            /* Sembunyikan header tabel bawaan */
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
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .table td {
            text-align: right;
            padding: 12px 15px 12px 45%;
            /* Sisakan ruang kiri untuk label */
            position: relative;
            border-bottom: 1px solid #f1f5f9;
            min-height: 40px;
        }

        /* Menampilkan Label Kolom di sisi kiri menggunakan data-label */
        .table td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            width: 40%;
            text-align: left;
            font-weight: bold;
            color: #4a5568;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
        }

        .td-judul {
            max-width: 100%;
            text-align: right;
        }

        /* Penyesuaian khusus area Aksi di Mobile */
        .table td:last-child {
            border-bottom: 0;
            text-align: center;
            padding: 15px;
            background: #f8fafc;
            /* Beri warna beda agar tombol aksi menonjol */
        }

        .table td:last-child::before {
            display: none;
            /* Sembunyikan tulisan "Aksi" agar tombol leluasa */
        }

        .action-buttons {
            justify-content: stretch;
            /* Tombol memanjang di mobile */
        }

        .btn-action {
            flex: 1;
            /* Tombol berbagi ruang seimbang */
            text-align: center;
            padding: 10px;
        }
    }
</style>

<main style="max-width:1100px; margin:40px auto; padding:0 20px;">

    <div style="background:white; padding:25px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; flex-wrap:wrap; gap:10px;">
            <h2 style="color: #2c7a7b; margin:0;">Daftar Program Donasi</h2>
            <a href="<?= base_url('admin/donasi/add') ?>" style="background:#3182ce; color:white; padding:10px 18px; border-radius:6px; text-decoration:none; font-weight:bold; font-size:14px;">
                + Tambah Artikel
            </a>
        </div>

        <div>
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Gambar</th>
                        <th>Judul</th>
                        <th width="15%">Tanggal</th>
                        <th width="10%">Status</th>
                        <th width="20%" style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($donasi as $row): ?>
                        <tr>
                            <td data-label="No"><?= $no++ ?></td>

                            <td data-label="Gambar">
                                <?php if (!empty($row['gambar'])): ?>
                                    <img src="<?= base_url('uploads/' . esc($row['gambar'])) ?>" style="width:80px; height:60px; border-radius:6px; object-fit:cover;">
                                <?php else: ?>
                                    <span style="color:#a0aec0; font-size:13px; font-style:italic;">Tanpa Gambar</span>
                                <?php endif; ?>
                            </td>

                            <td data-label="Judul" class="td-judul">
                                <strong><?= esc($row['judul']) ?></strong>
                            </td>

                            <td data-label="Tanggal">
                                <?= date('d M Y', strtotime($row['tanggal_post'])) ?>
                            </td>

                            <td data-label="Status" style="text-align: center;">
                                <?php if (strtolower($row['status_donasi']) === 'aktif'): ?>
                                    <span style="color:#38a169; font-size:1.5rem;" title="Aktif">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </span>
                                <?php else: ?>
                                    <span style="color:#e53e3e; font-size:1.5rem;" title="Ditutup">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td data-label="Aksi">
                                <div class="action-buttons">
                                    <a href="<?= base_url('admin/donasi/edit/' . $row['id']) ?>" class="btn-action btn-edit" title="Edit Artikel">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <?php if (strtolower($row['status_donasi']) === 'aktif'): ?>
                                        <a href="<?= base_url('admin/donasi/status/' . $row['id'] . '/close') ?>" class="btn-action btn-close" title="Tutup Program">
                                            <i class="bi bi-lock-fill"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url('admin/donasi/status/' . $row['id'] . '/open') ?>" class="btn-action btn-open" title="Buka Program">
                                            <i class="bi bi-unlock-fill"></i>
                                        </a>
                                    <?php endif; ?>

                                    <button onclick="hapusDonasi(<?= $row['id'] ?>)" class="btn-action btn-delete" title="Hapus Program">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($donasi)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding:30px; color:#a0aec0; font-style:italic;">
                                Belum ada program donasi.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
    function hapusDonasi(id) {
        Swal.fire({
            title: 'Hapus Program?',
            text: 'Data dan gambar tidak bisa dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e53e3e',
            cancelButtonColor: '#718096',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('<?= base_url('admin/donasi/delete/') ?>' + id, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus!',
                                    text: data.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                })
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Gagal', data.message, 'error');
                        }
                    });
            }
        });
    }

    <?php if (session()->getFlashdata('success')) : ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= session()->getFlashdata('success') ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php endif; ?>
</script>
<?= $this->endSection() ?>