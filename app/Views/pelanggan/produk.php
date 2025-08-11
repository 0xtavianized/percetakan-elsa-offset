<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <?php if (!empty($produk)): ?>
        <?php foreach ($produk as $p): ?>
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 d-flex flex-column">
                    <img class="card-img-top img-fluid" src="<?= base_url('dist/img/produk/' . $p['foto']) ?>"
                        alt="Card image cap" style="height: 20rem; object-fit: cover;" />
                    <div class="card-body d-flex flex-column">
                        <h4 class="card-title">
                            <?= $p['nama'] ?>
                            <a href="<?= base_url('kategori/' . $p['id_kategori']) ?>">
                                / <span class="text-info"><?= $p['namaK'] ? $p['namaK'] : '-' ?></span>
                            </a>
                        </h4>
                        <p class="card-text"><?= $p['deskripsi'] ?></p>
                        <h5 class="card-text">Rp
                            <?= number_format($p['harga'], '0', ',', '.') . ' / ' . $p['satuan'] ?>
                        </h5>
                        <div class="mt-auto">
                            <a class="btn btn-primary w-100" data-bs-toggle="modal"
                                data-bs-target="#modalKeranjang<?= $p['id_produk'] ?>">Tambah ke
                                Keranjang</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade modal-borderless" id="modalKeranjang<?= $p['id_produk'] ?>" tabindex="-1" role="dialog"
                aria-labelledby="modalKeranjangLabel<?= $p['id_produk'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalKeranjangLabel<?= $p['id_produk'] ?>">Peringatan!</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <i data-feather="x"></i>
                            </button>
                        </div>
                        <form action="<?= base_url('keranjang/tambah/' . $p['id_produk']) ?>" method="POST"
                            enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="jumlah-floating" class="form-label">Jumlah</label>
                                    <input type="number" id="jumlah-floating" class="form-control jumlah-input" name="qty"
                                        placeholder="Jumlah" />
                                    <input type="hidden" name="id_produk" value="<?= $p['id_produk'] ?>">
                                </div>
                                <div class="form-group">
                                    <label for="jumlah-floating" class="form-label">Desain (Jika ada)</label>
                                    <input type="file" id="jumlah-floating" class="form-control jumlah-input" name="desain"
                                        placeholder="Jumlah" />
                                </div>
                                <div class="form-group">
                                    <label for="total" class="form-label">Total</label>
                                    <p class="total-text"></p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-light-success" data-bs-dismiss="modal">
                                    Tambahkan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning" role="alert">
                <h4 class="alert-heading">Tidak ada produk</h4>
                <p>Maaf, saat ini tidak ada produk yang tersedia.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modals = document.querySelectorAll('.modal');

        modals.forEach(function (modal) {
            const inputJumlah = modal.querySelector('.jumlah-input');
            const totalText = modal.querySelector('.total-text');

            const idProduk = modal.id.replace('modalKeranjang', '');

            // Ambil harga dari PHP sesuai produk
            const hargaProduk = <?= json_encode(array_column($produk, 'harga', 'id_produk')) ?>;
            const harga = parseInt(hargaProduk[idProduk]);

            if (inputJumlah && totalText && !isNaN(harga)) {
                inputJumlah.addEventListener('input', function () {
                    const jumlah = parseInt(this.value) || 0;
                    const total = jumlah * harga;
                    totalText.textContent = 'Rp ' + total.toLocaleString('id-ID');
                });
                inputJumlah.dispatchEvent(new Event('input'));
            }
        });
    });
</script>

<?= $this->endSection() ?>