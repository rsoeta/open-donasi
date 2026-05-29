<table border="1">
    <tr style="background:#2c7a7b; color:white; font-weight:bold;">
        <th>No</th>
        <th>Program Donasi</th>
        <th>Status</th>
        <th>Tanggal Ditutup</th>
        <th>Jumlah Donatur</th>
        <th>Total Dana (Rp)</th>
    </tr>
    <?php $no = 1;
    foreach ($data as $r): ?>
        <tr>
            <td style="text-align:center;"><?= $no++ ?></td>
            <td><?= esc($r['judul']) ?></td>
            <td style="text-align:center;"><?= ucfirst($r['status_donasi']) ?></td>
            <td style="text-align:center;"><?= $r['tanggal_ditutup'] ?? '-' ?></td>
            <td style="mso-number-format:'#,##0'; text-align:right;"><?= intval($r['jumlah_donatur']) ?></td>
            <td style="mso-number-format:'#,##0'; text-align:right;"><?= round($r['total_donasi']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>