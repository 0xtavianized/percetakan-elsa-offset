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
                <a href="<?= base_url('admin/produk/tambah') ?>" class="btn btn-primary">
                    Tambah
                    Produk</a>
            </h5>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($produk)): ?>
                        <?php foreach ($produk as $p): ?>
                            <tr>
                                <td>
                                    <?= $p['kode'] ?>
                                </td>
                                <td><?= $p['nama'] . ' ' ?><?php if ($p['status'] == 1): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $p['deskripsi'] ?>
                                </td>
                                <td><?= $p['namaK'] ? $p['namaK'] : '<b>-</b>' ?></td>
                                <td>
                                    <?= "Rp" . number_format($p['harga'], '0', ',', '.') ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('dist/img/produk/' . $p['foto']) ?>" class="btn btn-info btn-md"
                                        target="_blank">Lihat</a>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/produk/edit/' . $p['id_produk']) ?>" class="btn btn-warning"><i
                                            class="bi bi-pencil"></i></a>
                                    <?php if ($p['status'] == 1): ?>
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#modalHapus<?= $p['id_produk'] ?>"><i
                                                class="bi bi-eye-slash"></i></button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                            data-bs-target="#modalHapus<?= $p['id_produk'] ?>"><i class="bi bi-eye"></i></button>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <?php if ($p['status'] == 1): ?>
                                <div class="modal fade modal-borderless" id="modalHapus<?= $p['id_produk'] ?>" tabindex="-1"
                                    role="dialog" aria-labelledby="modalHapusLabel<?= $p['id_produk'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalHapusLabel<?= $p['id_produk'] ?>">Peringatan!</h5>
                                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                    <i data-feather="x"></i>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah anda yakin ingin menonaktifkan produk
                                                    <strong><?= esc($p['nama']) ?></strong>?
                                                </p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                                <a href="<?= base_url('admin/produk/nonaktif/' . $p['id_produk']) ?>"
                                                    class="btn btn-danger btn-hapus" data-id="<?= $p['id_produk'] ?>">
                                                    Nonaktifkan
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="modal fade modal-borderless" id="modalHapus<?= $p['id_produk'] ?>" tabindex="-1"
                                    role="dialog" aria-labelledby="modalHapusLabel<?= $p['id_produk'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalHapusLabel<?= $p['id_produk'] ?>">Peringatan!</h5>
                                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                    <i data-feather="x"></i>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah anda yakin ingin mengaktifkan produk
                                                    <strong><?= esc($p['nama']) ?></strong>?
                                                </p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                                <a href="<?= base_url('admin/produk/aktif/' . $p['id_produk']) ?>"
                                                    class="btn btn-success btn-hapus" data-id="<?= $p['id_produk'] ?>">
                                                    Aktifkan
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif ?>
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
                    <h5 class="modal-title" id="modalProgressTitle">Menghapus data...</h5>
                </div>
                <div class="modal-body">
                    <div id="progressWrapper" class="progress progress-info mb-4 d-none">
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

            const title = btn.classList.contains('btn-danger') ? 'Menonaktifkan data...' : 'Mengaktifkan data...';
            document.getElementById('modalProgressTitle').innerText = title;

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