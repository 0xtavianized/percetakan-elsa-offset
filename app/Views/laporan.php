<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;

        @page {
            size: F4 landscape;
            margin: 5mm;
        }
    }

    table {
        width: 100%;
        border: 1px solid black;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid black;
        padding: 5px;
    }
</style>

<body>
    <?php
    if ($startDate instanceof DateTime) {
        $startDate = $startDate->format('Y-m-d H:i:s');
    } else {
        $startDate = new DateTime($startDate);
    }
    ?>
    <?php
    if ($endDate instanceof DateTime) {
        $endDate = $endDate->format('Y-m-d H:i:s');
    } else {
        $endDate = new DateTime($endDate);
    }
    ?>
    <h1>Laporan Transaksi Elsa Offset</h1>
    <p>Tanggal : <?= date_format($startDate, 'l, j F Y') . ' - ' . date_format($endDate, 'l, j F Y') ?></p>
    <?php if (isset($transaksi) && !empty($transaksi)): ?>
        <table cellpadding="7">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Transaksi</th>
                    <th>Nama</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Waktu</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($transaksi as $t): ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++ ?></td>
                        <td><?= $t['id_trx'] ?></td>
                        <td><?= $t['nama_pelanggan'] ?></td>
                        <td><?= "Rp" . number_format($t['total'], 0, ',', '.') ?></td>
                        <td><?= $t['metode_byr'] ?></td>
                        <td><?= date('d-m-Y / H:i:s', strtotime($t['waktu'])) ?></td>
                        <td><?= $t['status'] == 'settlement' ? 'Lunas' : $t['status'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3>Total Transaksi: <?= count($transaksi) ?></h3>
        <h3>Total Pendapatan: Rp <?= number_format($total, 0, ',', '.') ?></h3>
    <?php else: ?>
        <p>Tidak ada data transaksi untuk tanggal yang dipilih.</p>
    <?php endif; ?>
</body>

</html>