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
            <h5 class="card-title">
                <a href="<?= base_url('admin/user-p/tambah') ?>" class="btn btn-primary">
                    Tambah
                    User Pelanggan</a>
            </h5>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Jenis Kelamin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pelanggan)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($pelanggan as $p): ?>
                            <tr>
                                <td>
                                    <?= $no++ ?>
                                </td>
                                <td><?= $p['nama'] ?></td>
                                <td>
                                    <?= $p['username'] ?>
                                </td>
                                <td>
                                    <?= $p['alamat'] ?>
                                </td>
                                <td><?= $p['no_hp'] ?></td>
                                <td><?= $p['jenis_kelamin'] ?></td>
                                <td>
                                    <a href="<?= base_url('admin/user-p/edit/' . $p['id_user']) ?>" class="btn btn-warning"><i
                                            class="bi bi-pencil"></i></a>
                                    <?php if ($p['id_user'] != $user['id_user']): ?>
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#modalHapus<?= $p['id_user'] ?>"><i class="bi bi-trash"></i></button>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <div class="modal fade modal-borderless" id="modalHapus<?= $p['id_user'] ?>" tabindex="-1"
                                role="dialog" aria-labelledby="modalHapusLabel<?= $p['id_user'] ?>" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalHapusLabel<?= $p['id_user'] ?>">Peringatan!</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <i data-feather="x"></i>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Apakah anda yakin ingin menghapus data profile
                                                <strong><?= esc($p['nama']) ?></strong>?
                                            </p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                                Batal
                                            </button>
                                            <a href="<?= base_url('admin/user/hapus/' . $p['id_user']) ?>"
                                                class="btn btn-danger btn-hapus" data-id="<?= $p['id_user'] ?>">
                                                Hapus
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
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

    <div class="modal fade modal-borderless" id="modalProgress" tabindex="-1" role="dialog"
        aria-labelledby="modalProgress" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalProgress">Menghapus data...</h5>
                </div>
                <div class="modal-body">
                    <div id="progressWrapper" class="progress progress-danger mb-4 d-none">
                        <div id="progressBar" class="progress-bar progress-bar-striped" role="progressbar"
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
<script>
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const modalId = 'modalHapus' + btn.getAttribute('data-id');
            const modalElement = document.getElementById(modalId);
            const modalInstance = bootstrap.Modal.getInstance(modalElement);

            if (modalInstance) {
                modalInstance.hide();
            }

            const progressWrapper = document.getElementById('progressWrapper');
            const progressBar = document.getElementById('progressBar');
            progressWrapper.classList.remove('d-none');
            progressBar.style.width = '0%';
            progressBar.setAttribute('aria-valuenow', 0);

            const modalProgress = new bootstrap.Modal(document.getElementById('modalProgress'));
            modalProgress.show();

            let progress = 0;
            const interval = setInterval(function () {
                progress += 10;
                progressBar.style.width = progress + '%';
                progressBar.setAttribute('aria-valuenow', progress);

                if (progress >= 100) {
                    clearInterval(interval);
                    window.location.href = btn.getAttribute('href');
                }
            }, 70);
        });
    });
</script>


<?= $this->endSection() ?>