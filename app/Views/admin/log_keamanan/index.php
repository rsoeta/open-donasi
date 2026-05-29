<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .table-container {
        width: 100%;
        overflow-x: auto;
        margin-top: 20px;
    }

    .table-log {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        text-align: left;
    }

    .table-log th,
    .table-log td {
        padding: 12px 15px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-log th {
        background-color: #f8fafc;
        color: #4a5568;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
    }

    .table-log tr:hover {
        background-color: #f1f5f9;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        color: white;
        display: inline-block;
        text-align: center;
        min-width: 70px;
    }

    .badge-success {
        background-color: #38a169;
    }

    .badge-failed {
        background-color: #e53e3e;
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

    .user-agent {
        font-size: 12px;
        color: #718096;
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
    }
</style>

<main style="max-width:1000px; margin:40px auto; padding:0 20px;">

    <a href="<?= base_url('admin/dashboard') ?>" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>

    <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        <h2 style="color: #2c7a7b; margin-top: 0; margin-bottom: 5px;"><i class="bi bi-shield-lock"></i> Log Aktivitas Keamanan</h2>
        <p style="color: #718096; font-size: 14px; margin-bottom: 20px;">Menampilkan 100 riwayat percobaan login terakhir ke sistem Admin.</p>

        <div class="table-container">
            <table class="table-log">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Email Digunakan</th>
                        <th>IP Address</th>
                        <th>Perangkat / Browser</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)) : ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px; color: #a0aec0;">Belum ada riwayat aktivitas keamanan.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($logs as $log) : ?>
                            <tr>
                                <td style="white-space: nowrap;"><?= date('d M Y, H:i', strtotime($log['created_at'])) ?> WIB</td>
                                <td><strong><?= esc($log['email_attempt']) ?></strong></td>
                                <td>
                                    <span style="background: #edf2f7; padding: 3px 8px; border-radius: 4px; font-family: monospace;">
                                        <?= esc($log['ip_address']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="user-agent" title="<?= esc($log['user_agent']) ?>">
                                        <?= esc($log['user_agent']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($log['status'] === 'success') : ?>
                                        <span class="badge badge-success">SUKSES</span>
                                    <?php else : ?>
                                        <span class="badge badge-failed">GAGAL</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?= $this->endSection() ?>