
<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Tagihan Saya</h3>
            <p class="text-muted mb-0">Nomor Rumah: <strong><?= $data['warga']['no_rumah'] ?? '-' ?></strong></p>
        </div>
        <div class="btn-group">
            <a href="<?= BASEURL ?>/dashboard/warga" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>
            <a href="<?= BASEURL ?>/payment/history" class="btn btn-info">
                <i class="bi bi-history"></i> Riwayat
            </a>
        </div>
    </div>

    <!-- RINGKASAN TAGIHAN -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-12">
            <div class="card bg-light border-start border-danger border-4 p-3">
                <h6 class="text-muted mb-2">Total Iuran</h6>
                <h4 class="fw-bold text-danger">Rp<?= number_format($data['total_iuran'] ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>

        <div class="col-md-3 col-12">
            <div class="card bg-light border-start border-success border-4 p-3">
                <h6 class="text-muted mb-2">Sudah Bayar</h6>
                <h4 class="fw-bold text-success">Rp<?= number_format($data['total_bayar'] ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>

        <div class="col-md-3 col-12">
            <div class="card bg-light border-start border-warning border-4 p-3">
                <h6 class="text-muted mb-2">Sisa Hutang</h6>
                <h4 class="fw-bold text-warning">Rp<?= number_format($data['hutang'] ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>

        <div class="col-md-3 col-12">
            <div class="card bg-light border-start border-info border-4 p-3">
                <h6 class="text-muted mb-2">Status</h6>
                <h4 class="fw-bold">
                    <span class="badge <?= ($data['hutang'] ?? 0) > 0 ? 'bg-warning' : 'bg-success' ?>">
                        <?= ($data['hutang'] ?? 0) > 0 ? 'Ada Hutang' : 'Lunas' ?>
                    </span>
                </h4>
            </div>
        </div>
    </div>

    <!-- ALERT PESAN -->
    <?php if(isset($_SESSION['pesan'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i><?= $_SESSION['pesan'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['pesan']); endif; ?>

    <?php if(isset($_SESSION['pesan_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i><?= $_SESSION['pesan_error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['pesan_error']); endif; ?>

    <?php if(isset($_SESSION['pesan_warning'])): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="bi bi-hourglass-split me-2"></i><?= $_SESSION['pesan_warning'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['pesan_warning']); endif; ?>

    <!-- FORM PEMBAYARAN -->
    <form method="POST" action="<?= BASEURL ?>/payment/create" id="paymentForm">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50px">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th>No</th>
                        <th>Nama Iuran</th>
                        <th class="text-end">Jumlah Iuran</th>
                        <th class="text-end">Sudah Bayar</th>
                        <th class="text-end">Sisa</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Tanggal Bayar</th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
                        $no = 1;
                        $hasUnpaid = false;
                        // Show only unpaid (Belum Bayar) items with sisa > 0
                        foreach($data['detail'] as $det): 
                            $sisa = $det['jumlah'] - $det['bayar'];
                            $canPay = $sisa > 0 && $det['status_pembayaran'] === 'Belum Bayar';
                            
                            // Skip fully paid items (Lunas or sisa = 0)
                            if($det['status_pembayaran'] === 'Lunas' || $sisa <= 0):
                                continue;
                            endif;
                            $hasUnpaid = true;
                    ?>
                    <tr>
                        <td>
                            <input type="checkbox" name="pembayaran_ids[]" value="<?= $det['id_pembayaran'] ?>" data-amount="<?= $sisa ?>" data-label="<?= htmlspecialchars($det['nama_iuran'], ENT_QUOTES) ?>" class="form-check-input payment-checkbox">
                        </td>
                        <td><?= $no++ ?></td>
                        <td><strong><?= $det['nama_iuran'] ?></strong></td>
                        <td class="text-end">Rp<?= number_format($det['jumlah'], 0, ',', '.') ?></td>
                        <td class="text-end">
                            <span class="text-success">Rp<?= number_format($det['bayar'], 0, ',', '.') ?></span>
                        </td>
                        <td class="text-end">
                            <span class="text-danger fw-bold">Rp<?= number_format($sisa, 0, ',', '.') ?></span>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-warning">Belum Bayar</span>
                        </td>

                        <td class="text-center">
                            <?php if(!empty($det['tanggal'])): ?>
                                <?= date('d/m/Y', strtotime($det['tanggal'])) ?>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(!$hasUnpaid): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-check-circle me-2"></i>Semua iuran sudah lunas!
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>

                <tfoot>
                    <tr class="table-active fw-bold">
                        <td colspan="3" class="text-end">TOTAL:</td>
                        <td class="text-end">Rp<?= number_format($data['total_iuran'] ?? 0, 0, ',', '.') ?></td>
                        <td class="text-end">Rp<?= number_format($data['total_bayar'] ?? 0, 0, ',', '.') ?></td>
                        <td class="text-end">
                            <span class="badge bg-warning">Rp<?= number_format($data['hutang'] ?? 0, 0, ',', '.') ?></span>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php if(empty($data['detail'])): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i> Belum ada tagihan untuk Anda
        </div>
        <?php else: ?>

        <!-- INSTRUKSI PEMBAYARAN -->
        <div class="alert alert-info border-0">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-info-circle me-2"></i>Cara Membayar Tagihan:
            </h6>
            <ol class="mb-0 ps-3">
                <li>Pilih tagihan yang ingin dibayar dengan mencentang checkbox</li>
                <li>Masukkan email untuk menerima notifikasi pembayaran</li>
                <li>Klik tombol "Bayar Tagihan Terpilih"</li>
                <li>Pilih metode pembayaran di Midtrans Snap</li>
                <li>Selesaikan pembayaran dan status akan otomatis terupdate</li>
            </ol>
        </div>

        <!-- FORM INPUT EMAIL & BUTTON -->
        <hr class="my-4">
        
        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Email untuk Notifikasi Pembayaran</label>
                <input type="email" name="email" class="form-control form-control-lg" placeholder="nama@example.com" required>
                <small class="text-muted">Email ini akan menerima notifikasi pembayaran dari Midtrans</small>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Total Tagihan Terpilih</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text">Rp</span>
                    <input type="text" class="form-control" id="totalSelected" value="0" readonly>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 d-sm-flex justify-content-end">
            <a href="<?= BASEURL ?>/dashboard/warga" class="btn btn-secondary btn-lg">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
            </a>
            <button type="button" class="btn btn-success btn-lg" id="openSidebarBtn" disabled data-bs-toggle="offcanvas" data-bs-target="#paymentSidebar" aria-controls="paymentSidebar">
                <i class="bi bi-credit-card me-2"></i> Bayar Tagihan Terpilih
            </button>
        </div>

        <?php endif; ?>
    </form>

    <!-- PAID ITEMS (LUNAS) SECTION -->
    <?php 
        $paidItems = array_filter($data['detail'], function($det) {
            return $det['status_pembayaran'] === 'Lunas';
        });
    ?>
    <?php if(!empty($paidItems)): ?>
    <div class="card shadow-sm p-4 mt-4 border-start border-success border-4">
        <h5 class="fw-bold mb-3 text-success">
            <i class="bi bi-check-circle me-2"></i>Iuran Sudah Lunas
        </h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Iuran</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Tanggal Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($paidItems as $item): ?>
                    <tr class="table-success">
                        <td><?= $no++ ?></td>
                        <td><strong><?= $item['nama_iuran'] ?></strong></td>
                        <td class="text-end">Rp<?= number_format($item['jumlah'], 0, ',', '.') ?></td>
                        <td class="text-center">
                            <span class="badge bg-success">Lunas</span>
                        </td>
                        <td class="text-center">
                            <?php if(!empty($item['tanggal'])): ?>
                                <?= date('d/m/Y', strtotime($item['tanggal'])) ?>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

<!-- OFFCANVAS SIDEBAR FOR PAYMENT -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="paymentSidebar" aria-labelledby="paymentSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="paymentSidebarLabel">Ringkasan Pembayaran</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <p class="text-muted">Periksa kembali tagihan yang dipilih, lalu konfirmasi pembayaran.</p>
        <ul class="list-group mb-3" id="sidebarList">
            <!-- items injected by JS -->
        </ul>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>Total:</strong>
            <h4 id="sidebarTotal">Rp0</h4>
        </div>

        <div class="mb-3">
            <label class="form-label">Email notifikasi</label>
            <input type="email" id="sidebarEmail" class="form-control" placeholder="nama@example.com">
            <small class="text-muted">Email akan disalin ke form utama saat konfirmasi.</small>
        </div>

        <div class="d-grid">
            <button type="button" class="btn btn-primary btn-lg" id="confirmPayBtn" disabled>Konfirmasi & Bayar</button>
        </div>
    </div>
</div>

<!-- INFO PEMBAYARAN -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info">
                <h6 class="mb-0 text-white">
                    <i class="bi bi-info-circle me-2"></i>Informasi
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <strong>Total Tagihan:</strong> 
                    <br>Rp<?= number_format($data['total_iuran'] ?? 0, 0, ',', '.') ?>
                </p>
                <p class="mb-2">
                    <strong>Sudah Dibayar:</strong> 
                    <br>Rp<?= number_format($data['total_bayar'] ?? 0, 0, ',', '.') ?>
                </p>
                <p class="mb-0">
                    <strong>Sisa Hutang:</strong> 
                    <br>
                    <span class="fw-bold text-danger">Rp<?= number_format($data['hutang'] ?? 0, 0, ',', '.') ?></span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success">
                <h6 class="mb-0 text-white">
                    <i class="bi bi-credit-card me-2"></i>Metode Pembayaran
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-2"><i class="bi bi-bank me-2"></i><strong>Transfer Bank</strong></p>
                <p class="mb-2"><i class="bi bi-phone me-2"></i><strong>E-Wallet:</strong> GCash, OVO, DANA, LinkAja</p>
                <p class="mb-0"><i class="bi bi-credit-card me-2"></i><strong>Kartu Kredit & Cicilan</strong></p>
            </div>
        </div>
    </div>
</div>

<script>
    // Data untuk hitung total (dibangun dari server, aman via JSON)
    <?php
        $pd = [];
        foreach($data['detail'] as $det) {
            $sisa = $det['jumlah'] - $det['bayar'];
            if ($sisa > 0 && $det['status_pembayaran'] === 'Belum Bayar' && !empty($det['id_pembayaran'])) {
                $pd[(string)$det['id_pembayaran']] = (int)$sisa;
            }
        }
    ?>
    const paymentData = <?= json_encode($pd, JSON_UNESCAPED_UNICODE) ?>;

    // Select all checkbox (guard jika elemen tidak ada)
    const selectAllEl = document.getElementById('selectAll');
    if (selectAllEl) {
        selectAllEl.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.payment-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateTotal();
        });
    }

    // Update total & button state (attach listeners if any checkboxes exist)
    const paymentCheckboxes = document.querySelectorAll('.payment-checkbox');
    if (paymentCheckboxes.length) {
        paymentCheckboxes.forEach(cb => cb.addEventListener('change', updateTotal));
    }

    function updateTotal() {
        const checked = document.querySelectorAll('.payment-checkbox:checked');
        const submitBtn = document.getElementById('submitBtn');
        const totalInput = document.getElementById('totalSelected');
        
        let total = 0;
        checked.forEach(cb => {
            // Prioritize data-amount attribute if present, otherwise lookup in paymentData
            const amountAttr = cb.getAttribute('data-amount');
            if (amountAttr) {
                total += parseFloat(amountAttr) || 0;
            } else {
                const id = cb.value;
                if (paymentData[id]) {
                    total += paymentData[id];
                }
            }
        });

        // Update total input
        totalInput.value = new Intl.NumberFormat('id-ID').format(total);

        // Update button state
        // Enable main open-sidebar button
        const openSidebarBtn = document.getElementById('openSidebarBtn');
        if (openSidebarBtn) openSidebarBtn.disabled = (checked.length === 0);

        // Populate sidebar list and total
        const sidebarList = document.getElementById('sidebarList');
        const sidebarTotal = document.getElementById('sidebarTotal');
        const confirmPayBtn = document.getElementById('confirmPayBtn');
        if (sidebarList) {
            sidebarList.innerHTML = '';
            checked.forEach(cb => {
                const label = cb.getAttribute('data-label') || ('Tagihan ' + cb.value);
                const amount = parseFloat(cb.getAttribute('data-amount')) || (paymentData[cb.value] || 0);
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';
                li.innerHTML = `<span>${label}</span><span>Rp${new Intl.NumberFormat('id-ID').format(amount)}</span>`;
                sidebarList.appendChild(li);
            });
            if (sidebarTotal) sidebarTotal.textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(total);
            if (confirmPayBtn) confirmPayBtn.disabled = (checked.length === 0);
        }
    }

    // Validate form on submit
    // We'll validate on the confirm button instead to allow offcanvas review
    const confirmBtn = document.getElementById('confirmPayBtn');
    if (confirmBtn) {
        confirmBtn.addEventListener('click', function() {
            const checkedCount = document.querySelectorAll('.payment-checkbox:checked').length;
            if (checkedCount === 0) {
                alert('Pilih minimal satu tagihan untuk dibayar!');
                return;
            }

            // Prefer sidebar email, fallback to main form email
            const sidebarEmail = document.getElementById('sidebarEmail')?.value || '';
            const mainEmailInput = document.querySelector('input[name="email"]');
            const finalEmail = sidebarEmail.trim() || (mainEmailInput ? mainEmailInput.value.trim() : '');
            if (!finalEmail) {
                alert('Masukkan email untuk notifikasi pembayaran!');
                return;
            }

            // Copy email back to main form and submit
            if (mainEmailInput) mainEmailInput.value = finalEmail;

            // Submit the main form
            const form = document.getElementById('paymentForm');
            if (form) form.submit();
        });
    }

    // Initial state
    updateTotal();
</script>

