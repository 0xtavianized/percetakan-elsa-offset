<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<section class="section">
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
                    <li><?= session()->getFlashdata('error') ?></li>
                <?php endif; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-success alert-dismissible show fade">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif ?>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Masukkan data produk</h5>
        </div>
        <div class="card-body">
            <form id="formTambah" action="<?= base_url('admin/produk/edit/' . $p['id_produk']) ?>" method="POST"
                enctype="multipart/form-data" data-parsley-validate>
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <label for="kode-lengkap-column" class="form-label">Kode Produk</label>
                            <input type="text" id="kode-lengkap-column" class="form-control" placeholder="Kode Produk"
                                name="kode" data-parsley-required="true" value="<?= esc($p['kode']) ?>" />
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <label for="nama-lengkap-column" class="form-label">Nama Produk</label>
                            <input type="text" id="nama-lengkap-column" class="form-control" placeholder="Nama Produk"
                                name="nama" data-parsley-required="true" value="<?= esc($p['nama']) ?>" />
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <label for="nohp-floating" class="form-label">Harga</label>
                            <input type="number" id="nohp-floating" class="form-control" name="harga"
                                placeholder="Harga" data-parsley-required="true" value="<?= esc($p['harga']) ?>" />
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group">
                            <label for="kategori-column" class="form-label">Kategori</label>
                            <fieldset class="form-group">
                                <select class="form-select" id="basicSelect" name="kategori">
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    <?php foreach ($kategori as $kat): ?>
                                        <option value="<?= esc($kat['id_kategori']) ?>"><?= esc($kat['nama']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-md-12 col-12">
                        <div class="form-group mandatory">
                            <label for="deskripsi-column" class="form-label">Deskripsi</label>
                            <input type="text" id="deskripsi-column" class="form-control" placeholder="Deskripsi"
                                name="deskripsi" data-parsley-required="true" value="<?= esc($p['deskripsi']) ?>" />
                        </div>
                    </div>
                    <div class="col-md-12 col-12">
                        <div class="form-group mandatory">
                            <label for="foto-column" class="form-label">Foto (Tidak usah upload jika tidak ingin
                                diubah)</label>
                            <input type="file" id="foto-column" class="form-control image-preview-filepond" name="foto"
                                placeholder="foto" data-parsley-required="true" />
                        </div>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5" type="submit">
                        Simpan
                    </button>
            </form>
        </div>
    </div>
</section>

<div class="modal fade modal-borderless" id="modalProgress" tabindex="-1" role="dialog" aria-labelledby="modalProgress"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProgress">Menyimpan data...</h5>
            </div>
            <div class="modal-body">
                <div id="progressWrapper" class="progress progress-info mb-4 d-none">
                    <div id="progressBar" class="progress-bar progress-bar-striped" role="progressbar" style="width: 0%"
                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('formTambah').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = this;
        const progressWrapper = document.getElementById('progressWrapper');
        const progressBar = document.getElementById('progressBar');

        progressWrapper.classList.remove('d-none');
        progressBar.style.width = '0%';
        progressBar.setAttribute('aria-valuenow', 0);

        const modal = new bootstrap.Modal(document.getElementById('modalProgress'));
        modal.show();

        let progress = 0;
        const interval = setInterval(function () {
            progress += 10;
            progressBar.style.width = progress + '%';
            progressBar.setAttribute('aria-valuenow', progress);

            if (progress >= 100) {
                clearInterval(interval);
                form.submit();
            }
        }, 70);
    });

</script>

<?= $this->endSection() ?>