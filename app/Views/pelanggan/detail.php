<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<section class="section">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible show fade">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible show fade">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h4><?= $id_trx ?></h4>
                </div>
                <div class="col-md-6 text-end">
                    <a class="btn btn-info" href="<?= base_url('transaksi/cetak-nota/' . $id_trx) ?>">Cetak Nota</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transaksi)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($transaksi as $p): ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td>
                                    <?= $p['namaP'] ?>
                                </td>
                                <td>
                                    Rp <?= number_format($p['harga'], '0', ',', '.') . ' / ' . $p['satuan'] ?>
                                </td>
                                <td><?= $p['qty'] . ' ' . $p['satuan'] ?></td>
                                <td>
                                    Rp <?= number_format($p['subtotal'], '0', ',', '.') ?>
                                </td>
                                <td>
                                    <?php if ($p['status'] == 0): ?>
                                        <span class="badge bg-warning">Proses</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data.</td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
            <h3 class="mt-4">Total : Rp <?= number_format($transaksi[0]['total'], '0', ',', '.') ?></h3>
        </div>
    </div>

</section>

<?= $this->endSection() ?>