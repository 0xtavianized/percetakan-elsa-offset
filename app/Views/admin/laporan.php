<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? session()->getFlashdata('error'); ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible show fade">
        Error :
        <ul>
            <?php if (is_array($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li><?= esc($errors) ?></li>
            <?php endif; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<div class="col-12 col-lg-12">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Pilih Tanggal Laporan</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= base_url('admin/laporan/cetak') ?>" enctype="multipart/form-data">
                <div class="col-md-12 col-12">
                    <div class="form-group">
                        <label for="tanggal-column" class="form-label">Tanggal</label>
                        <input type="text" name="tanggal" class="form-control flatpickr-range mb-3"
                            placeholder="Pilih tanggal..">
                    </div>
                    <div class="col-md-12 col-12">
                        <div class="form-group">
                            <label for="status-column" class="form-label">Status Transaksi</label>
                            <fieldset class="form-group">
                                <select class="form-select" id="basicSelect" name="status">
                                    <option value="semua">Semua Status</option>
                                    <option value="settlement">Lunas</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Cetak Laporan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>