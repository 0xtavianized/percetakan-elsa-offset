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
<div class="row">
    <div class="col-md-8">
        <div class="row">
            <?php if (!empty($keranjang)): ?>
                <?php foreach ($keranjang as $k): ?>
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3><?= $k['namaP'] ?></h3>
                            </div>
                            <div class="card-body">
                                <p class="mb-2">Harga : Rp<?= number_format($k['harga'], 0, ',', '.') . ' / ' . $k['satuan'] ?>
                                </p>
                                <p class="mb-2">Jumlah : <?= $k['qty'] . ' ' . $k['satuan'] ?></p>
                                <p class="mb-4">Subtotal: Rp <?= number_format($k['subtotal'], 0, ',', '.') ?></p>
                                <div class="mt-auto">
                                    <a class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalKeranjang<?= $k['id_keranjang'] ?>">Ubah</a>
                                    <a class="btn btn-danger"
                                        href="<?= base_url('keranjang/hapus/' . $k['id_keranjang']) ?>">Hapus
                                        dari
                                        keranjang</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade modal-borderless" id="modalKeranjang<?= $k['id_keranjang'] ?>" tabindex="-1"
                        role="dialog" aria-labelledby="modalKeranjangLabel<?= $k['id_keranjang'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalKeranjangLabel<?= $k['id_keranjang'] ?>">Peringatan!</h5>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                        <i data-feather="x"></i>
                                    </button>
                                </div>
                                <form action="<?= base_url('keranjang/edit/' . $k['id_keranjang']) ?>" method="POST"
                                    enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="jumlah-floating" class="form-label">Jumlah</label>
                                            <input type="number" value="<?= esc($k['qty']) ?>" class="form-control jumlah-input"
                                                name="qty" placeholder="Jumlah" />
                                            <input type="hidden" name="id_produk" value="<?= $k['id_produk'] ?>">
                                            <input type="hidden" name="id_keranjang" value="<?= $k['id_keranjang'] ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="jumlah-floating" class="form-label">Jumlah</label>
                                            <input type="file" value="<?= esc($k['desain']) ?>"
                                                class="form-control jumlah-input" name="desain" />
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
                                            Simpan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Keranjang Kosong!</h4>
                        </div>
                        <div class="card-body">
                            <h5>Silahkan masukkan produk ke keranjang.</h5>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Total Belanja</h4>
            </div>
            <div class="card-body">
                <p class="mb-2">Total Belanja: Rp <?= number_format($total, 0, ',', '.') ?></p>
                <p class="mb-4">Diskon: Rp <?= number_format($diskon, 0, ',', '.') ?></p>
                <h4 class="mb-4">Total Bayar: Rp <?= number_format($totalFix, 0, ',', '.') ?></h4>
                <a class="btn btn-success w-100" <?= $total > 0 ? 'id="pay-button" disable' : '' ?>>Bayar</a>
            </div>
        </div>
    </div>
</div>
<?php if ($total > 0): ?>
    <script type="text/javascript" src="https://app.midtrans.com/snap/snap.js"
        data-client-key="Mid-client-2AqttQK-3IV2wygz"></script>
    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            window.snap.pay('<?= $snapToken ?>', {
                onSuccess: function (result) {
                    console.log('Transaksi berhasil: ', result);
                    fetch("<?= base_url('transaksi/success') ?>", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-Requested-With": "XMLHttpRequest"
                        },
                        body: JSON.stringify({
                            order_id: result.order_id,
                            payment_type: result.payment_type,
                            transaction_status: result.transaction_status,
                            gross_amount: result.gross_amount,
                            id_pelanggan: <?= $pelanggan['id_pelanggan'] ?>,
                            id_produk: <?= json_encode(array_column($keranjang, 'id_produk')) ?>,
                            jumlah: <?= json_encode(array_column($keranjang, 'qty')) ?>,
                            subtotal: <?= json_encode(array_column($keranjang, 'subtotal')) ?>
                        })
                    })
                        .then(response => {
                            if (!response.ok) {
                                return response.text().then(text => {
                                    throw new Error(`Server error: ${response.status} ${text}`);
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log("Response dari server:", data);
                            window.location.href = "<?= base_url('transaksi') ?>";
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan: ' + error.message);
                        });
                },
                onPending: function (result) {
                    console.log('Transaksi pending:', result);
                },
                onError: function (result) {
                    console.log('Transaksi error:', result);
                },
                onClose: function () {
                    console.log('User menutup popup tanpa menyelesaikan pembayaran');
                },
            });
        });
    </script>
<?php endif ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modals = document.querySelectorAll('.modal');

        const hargaProduk = <?= json_encode(array_column($keranjang, 'harga', 'id_keranjang')) ?>;

        modals.forEach(function (modal) {
            const inputJumlah = modal.querySelector('.jumlah-input');
            const totalText = modal.querySelector('.total-text');
            const idKeranjang = modal.id.replace('modalKeranjang', '');
            const harga = parseInt(hargaProduk[idKeranjang]);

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