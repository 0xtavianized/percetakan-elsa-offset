<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <?php foreach ($kategori as $k): ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <h4 class="card-title"><?= $k['nama'] ?></h4>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="mb-4"><?= $k['deskripsi'] ?></p>
                    <div class="mt-auto">
                        <a class="btn btn-info w-100" href="<?= base_url('kategori/' . $k['id_kategori']) ?>">Detail</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>