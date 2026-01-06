<div class="card shadow-sm p-4">
    <h3 class="fw-bold mb-4">Proses Pembayaran</h3>

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Instruksi:</strong> Klik tombol "Lanjut Pembayaran" di bawah untuk melanjutkan ke gateway pembayaran Midtrans.
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title mb-3">Ringkasan Pembayaran</h6>
                    <p class="mb-2">
                        <strong>Total Pembayaran:</strong>
                        <br>
                        <span class="fs-5 fw-bold text-success">
                            Rp<?= number_format($data['total_amount'], 0, ',', '.') ?>
                        </span>
                    </p>
                    <p class="mb-0">
                        <strong>ID Transaksi:</strong>
                        <br>
                        <small class="text-muted"><?= $data['transaction_id'] ?></small>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title mb-3">Metode Pembayaran</h6>
                    <p class="mb-0">
                        <i class="bi bi-credit-card me-2"></i> Transfer Bank
                        <br>
                        <i class="bi bi-phone me-2"></i> E-Wallet (GCash, OVO, DANA, LinkAja)
                        <br>
                        <i class="bi bi-building me-2"></i> Cicilan (Kredit)
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div id="snap-container"></div>

    <div class="mt-4 d-grid gap-2 d-sm-flex">
        <a href="<?= BASEURL ?>/warga/tagihan" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
        <button id="pay-button" class="btn btn-primary btn-lg">
            <i class="bi bi-credit-card me-2"></i> Lanjut Pembayaran
        </button>
    </div>
</div>

<!-- Midtrans Snap JS -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js"></script>
<script type="text/javascript">
    var payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function() {
        snap.pay('<?= $data['snap_token'] ?>', {
            onSuccess: function(result) {
                console.log('success');
                window.location.href = '<?= BASEURL ?>/payment/finish';
            },
            onPending: function(result) {
                console.log('pending');
                window.location.href = '<?= BASEURL ?>/payment/pending';
            },
            onError: function(result) {
                console.log('error');
                window.location.href = '<?= BASEURL ?>/payment/error';
            },
            onClose: function() {
                console.log('customer closed the popup without finishing the payment');
            }
        });
    });
</script>
