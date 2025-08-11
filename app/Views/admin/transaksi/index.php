<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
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
    <div class="card-body">
        <table class="table table-striped" id="table1">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Transaksi</th>
                    <th>Nama</th>
                    <th>Total</th>
                    <th>Waktu</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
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
                            <td><?= $p['id_trx'] ?></td>
                            <td>
                                <?= $p['nama'] ?>
                            </td>
                            <td>
                                Rp <?= number_format($p['total'], '0', ',', '.') ?>
                            </td>
                            <td><?= $p['waktu'] ?></td>
                            <td><?= $p['metode_byr'] ?></td>
                            <td>
                                <?php if ($p['status'] == 'settlement'): ?>
                                    <span class="badge bg-success">Lunas</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Belum Lunas</span>
                                <?php endif ?>
                            </td>
                            <td>
                                <a href="<?= session()->get('role') !== 'pelanggan' ? base_url('admin/transaksi/detail/' . $p['id_trx']) : base_url('transaksi/detail/' . $p['id_trx']) ?>"
                                    class="btn btn-info btn-sm">Detail</a>
                                <a href="<?= session()->get('role') !== 'pelanggan' ? base_url('admin/transaksi/cetak-nota/' . $p['id_trx']) : base_url('transaksi/cetak-nota/' . $p['id_trx']) ?>"
                                    class="btn btn-primary btn-sm">Cetak Nota</a>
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
    </div>
</div>

<?= $this->endSection() ?>