<table border="1">
    <tr style="background:#2c7a7b; color:white; font-weight:bold;">
        <th>No</th>
        <th>Tanggal Transaksi</th>
        <th>Nama Donatur</th>
        <th>Program Kampanye</th>
        <th>Nominal Tunai (Rp)</th>
        <th>Metode</th>
        <th>Kalkulasi Nilai Barang (Rp)</th>
        <th>Total Kontribusi (Rp)</th>
    </tr>
    <?php $no = 1;
    foreach ($data as $r): ?>
        <tr>
            <td style="text-align:center;"><?= $no++ ?></td>
            <td style="text-align:center;"><?= $r['tanggal_transaksi'] ?></td>
            <td><?= esc($r['nama_donatur']) ?></td>
            <td><?= esc($r['program']) ?></td>
            <td style="mso-number-format:'#,##0'; text-align:right;"><?= round($r['jumlah']) ?></td>
            <td style="text-align:center;"><?= strtoupper($r['metode']) ?></td>
            <td style="mso-number-format:'#,##0'; text-align:right;"><?= round($r['nilai_barang']) ?></td>
            <td style="mso-number-format:'#,##0'; text-align:right;"><?= round($r['jumlah'] + $r['nilai_barang']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>