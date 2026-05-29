<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .report-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .report-table th,
    .report-table td {
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
    }

    .report-table th {
        background: #2c7a7b;
        color: white;
        text-align: left;
    }

    .btn-export {
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        color: white;
        font-weight: bold;
        font-size: 13px;
        display: inline-block;
        margin-right: 5px;
    }

    .btn-excel {
        background: #2f855a;
    }

    .btn-pdf {
        background: #c53030;
    }

    .btn-filter {
        background: #2c7a7b;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .card-report {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .report-table thead {
            display: none;
        }

        .report-table tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #cbd5e0;
            border-radius: 8px;
            background: white;
            padding: 10px;
        }

        .report-table td {
            display: block;
            text-align: right;
            position: relative;
            padding-left: 50%;
            border-bottom: 1px solid #edf2f7;
        }

        .report-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            font-weight: bold;
            color: #4a5568;
        }

        .report-table td:last-child {
            border-bottom: 0;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<main style="max-width:1100px; margin:40px auto; padding:0 20px;">

    <div class="card-report">
        <h3 style="margin-top:0; color:#2c7a7b;"><i class="bi bi-funnel-fill"></i> Filter Rentang Tanggal</h3>
        <form method="GET" action="<?= base_url('admin/laporan') ?>" style="display:flex; gap:15px; flex-wrap:wrap; align-items: flex-end;">
            <div>
                <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Tanggal Mulai</label>
                <input type="date" name="start" value="<?= esc($start) ?>" style="padding:8px; border-radius:6px; border:1px solid #cbd5e0;">
            </div>
            <div>
                <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Tanggal Selesai</label>
                <input type="date" name="end" value="<?= esc($end) ?>" style="padding:8px; border-radius:6px; border:1px solid #cbd5e0;">
            </div>
            <button type="submit" class="btn-filter">Terapkan Filter</button>
            <?php if ($start || $end): ?>
                <a href="<?= base_url('admin/laporan') ?>" style="padding:10px 15px; background:#e2e8f0; color:#4a5568; text-decoration:none; border-radius:6px; font-size:14px; font-weight:bold;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card-report">
        <h3 style="margin-top:0; color:#2c7a7b;"><i class="bi bi-bar-chart-line-fill"></i> Statistik Perolehan Dana Donasi</h3>
        <div style="max-width: 100%; height: 300px; position: relative;">
            <canvas id="donasiChart"></canvas>
        </div>
    </div>

    <div class="card-report">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <h3 style="margin:0; color:#2c7a7b;"><i class="bi bi-collection-fill"></i> Ringkasan Program Donasi</h3>
            <div>
                <a href="<?= base_url('admin/laporan/excel-program?start=' . $start . '&end=' . $end) ?>" class="btn-export btn-excel"><i class="bi bi-file-earmark-excel"></i> Excel</a>
            </div>
        </div>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Program Donasi</th>
                    <th>Status</th>
                    <th>Jumlah Donatur</th>
                    <th>Total Dana Terkumpul</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($programs as $p): ?>
                    <tr>
                        <td data-label="Program"><strong><?= esc($p['judul']) ?></strong></td>
                        <td data-label="Status"><?= ucfirst($p['status_donasi']) ?></td>
                        <td data-label="Donatur"><?= $p['jumlah_donatur'] ?> Orang</td>
                        <td data-label="Total">Rp <?= number_format($p['total_donasi'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card-report">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <h3 style="margin:0; color:#2c7a7b;"><i class="bi bi-person-heart"></i> Rincian Transaksi Donatur</h3>
            <div>
                <a href="<?= base_url('admin/laporan/excel-donatur?start=' . $start . '&end=' . $end) ?>" class="btn-export btn-excel"><i class="bi bi-file-earmark-excel"></i> Excel</a>
            </div>
        </div>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Donatur</th>
                    <th>Program</th>
                    <th>Dana Tunai</th>
                    <th>Nilai Barang</th>
                    <th>Total Kontribusi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donaturs as $d): ?>
                    <tr>
                        <td data-label="Tanggal"><?= date('d/m/Y H:i', strtotime($d['tanggal_transaksi'])) ?></td>
                        <td data-label="Donatur"><strong><?= esc($d['nama_donatur']) ?></strong></td>
                        <td data-label="Program"><?= esc($d['nama_program']) ?></td>
                        <td data-label="Tunai">Rp <?= number_format($d['jumlah'], 0, ',', '.') ?></td>
                        <td data-label="Barang">Rp <?= number_format($d['nilai_barang'], 0, ',', '.') ?></td>
                        <td data-label="Total" style="color:#2c7a7b; font-weight:bold;">Rp <?= number_format($d['total_semua'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($donaturs)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#718096;">Tidak ada riwayat transaksi pada periode ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
    const ctx = document.getElementById('donasiChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [{
                label: 'Total Dana Masuk (Rp)',
                data: <?= json_encode($chart_data) ?>,
                backgroundColor: 'rgba(44, 122, 123, 0.7)',
                borderColor: '#2c7a7b',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>