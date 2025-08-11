<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 8px;
            margin: 0 auto;
            /* padding: 0 auto; */
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .detail {
            margin-bottom: 5px;
        }

        .detail table {
            margin-bottom: 5px;
            padding-left: 10px;
        }

        .detail-harga p,
        .detail-harga h3 {
            margin: 5px 0;
            padding: 0;
        }
    </style>
</head>

<body>
    <h2>NOTA TRANSAKSI</h2>
    <div class="detail" style="text-align: center"><?= $id_trx ?></div>
    <div class="detail" style="text-align: center"><?= $dmy . ' ' . $his ?></div>
    <div class="line"></div>
    <div class="detail">Nama : <?= $nama ?></div>
    <div class="detail">No. HP : <?= $no_hp ?></div>
    <div class="detail">Alamat : <?= $alamat ?></div>
    <div class="detail">Produk :
        <table style="width: 100%;">
            <tbody>
                <?php foreach ($produk as $p): ?>
                    <tr>
                        <td><?= $p['namaPr'] ?></td>
                        <td><?= $p['qty'] . ' ' . $p['satuan'] ?>
                        </td>
                        <td>Rp <?= number_format($p['subtotal'], '0', ',', '.') ?>
                        </td>
                        <td><?= $p['statusD'] == 1 ? 'Selesai' : 'Proses' ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <!-- <ol>
            
                <li>
                </li>
            
        </ol> -->
    </div>
    <div class="detail">Status : <strong><?= $statusT == 'settlement' ? 'Lunas' : 'Belum Lunas' ?></strong> </div>
    <br />
    <div class="detail-harga">
        <p>Subtotal : Rp <?= number_format($subtotal, '0', ',', '.') ?></p>
        <p>Diskon : Rp <?= number_format($diskon, '0', ',', '.') ?></p>
        <h3>Total : Rp <?= number_format($total, '0', ',', '.') ?></h3>
    </div>
    <div class="line"></div>
    <h2 class="detail" style="text-align: center;">ELSA OFFSET</h2>
    <p class="detail" style="text-align: center;">Jl. Raya No. 123, Jakarta</p>
</body>

</html>