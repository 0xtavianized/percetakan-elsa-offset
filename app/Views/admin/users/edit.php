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
                    <li><?= esc($errors) ?></li>
                <?php endif; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Masukkan data user</h5>
        </div>
        <div class="card-body">
            <form id="formTambah" action="<?= base_url('admin/user/edit/' . $u['id_user']) ?>" method="POST"
                enctype="multipart/form-data" data-parsley-validate>
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <label for="nama-lengkap-column" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama-lengkap-column" class="form-control" placeholder="Nama Lengkap"
                                name="nama" data-parsley-required="true" value="<?= esc($u['nama']) ?>" />
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <label for="username-column" class="form-label">Username</label>
                            <input type="text" id="username-column" class="form-control" placeholder="Username"
                                name="username" data-parsley-required="true" value="<?= esc($u['username']) ?>" />
                        </div>
                    </div>
                    <div class="col-md-12 col-12">
                        <div class="form-group mandatory">
                            <label for="alamat-column" class="form-label">Alamat</label>
                            <input type="text" id="alamat-column" class="form-control" placeholder="Alamat lengkap"
                                name="alamat" data-parsley-required="true" value="<?= esc($u['alamat']) ?>" />
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <label for="nohp-floating" class="form-label">No. HP</label>
                            <input type="number" id="nohp-floating" class="form-control" name="no_hp"
                                placeholder="081231231231" data-parsley-required="true"
                                value="<?= esc($u['no_hp']) ?>" />
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <label for="password-column" class="form-label">Password (tidak usah diisi jika tidak ingin
                                diubah)</label>
                            <input type="password" id="password-column" class="form-control" name="password"
                                placeholder="Password" data-parsley-required="false" />
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <fieldset>
                                <label class="form-label">
                                    Jenis Kelamin
                                </label>
                                <div class="form-check">
                                    <input class="form-check-input" value="Laki-laki" type="radio" name="jenis_kelamin"
                                        id="flexRadioDefault1" data-parsley-required="true"
                                        <?= $u['jenis_kelamin'] == 'Laki-laki' ? 'checked' : '' ?> />
                                    <label class="form-check-label form-label" for="flexRadioDefault1">
                                        Laki-laki
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" value="Perempuan" type="radio" name="jenis_kelamin"
                                        id="flexRadioDefault2" <?= $u['jenis_kelamin'] == 'Perempuan' ? 'checked' : '' ?> />
                                    <label class="form-check-label form-label" for="flexRadioDefault2">
                                        Perempuan
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-md-6 col-12">
                        <div class="form-group mandatory">
                            <label for="role-column" class="form-label">Role</label>
                            <fieldset class="form-group">
                                <select class="form-select" id="basicSelect" name="role">
                                    <option value="superuser" <?= $s ?>>Superuser</option>
                                    <option value="admin" <?= $s ?>>Admin</option>
                                    <option value="pelanggan" <?= $s ?>>Pelanggan</option>
                                </select>
                            </fieldset>
                        </div>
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