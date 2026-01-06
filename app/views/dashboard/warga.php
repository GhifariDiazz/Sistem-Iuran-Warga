<div class="mb-4">
    <h2 class="fw-bold">Halo Warga!</h2>
    <p class="text-muted">Selamat datang <?= $_SESSION['user']['username'] ?? 'Warga' ?>!
        <br>Berikut ringkasan informasi iuran Anda.</p>
</div>

<!-- SUMMARY CARDS -->
<div class="row g-4 mb-4">

    <div class="col-md-3 col-12">
        <div class="card shadow dashboard-card p-3 border-start border-danger border-4">
            <h6 class="text-muted mb-2">Total Tagihan</h6>
            <h3 id="warga-total_tagihan" class="fw-bold text-danger">Rp<?= number_format($data['total_tagihan'] ?? 0, 0, ',', '.') ?></h3>
            <small class="text-muted">Semua iuran aktif</small>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="card shadow dashboard-card p-3 border-start border-warning border-4">
            <h6 class="text-muted mb-2">Belum Dibayar</h6>
            <h3 id="warga-tagihan" class="fw-bold text-warning">Rp<?= number_format($data['tagihan'] ?? 0, 0, ',', '.') ?></h3>
            <small class="text-muted">Masih ada hutang</small>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="card shadow dashboard-card p-3 border-start border-success border-4">
            <h6 class="text-muted mb-2">Sudah Dibayar</h6>
            <h3 id="warga-pembayaran" class="fw-bold text-success">Rp<?= number_format($data['pembayaran'] ?? 0, 0, ',', '.') ?></h3>
            <small class="text-muted">Status pembayaran</small>
        </div>
    </div>

    <div class="col-md-3 col-12">
        <div class="card shadow dashboard-card p-3 border-start border-info border-4">
            <h6 class="text-muted mb-2">Status Terakhir</h6>
            <h3 id="warga-status_terakhir" class="fw-bold">
                <span id="warga-status_badge" class="badge <?= ($data['status_terakhir'] ?? '') === 'Lunas' ? 'bg-success' : 'bg-danger' ?> fs-6">
                    <?= $data['status_terakhir'] ?? 'Belum Ada' ?>
                </span>
            </h3>
            <small class="text-muted">Transaksi terakhir</small>
        </div>
    </div>

</div>

<!-- PROGRESS BAR -->
<?php if(($data['total_tagihan'] ?? 0) > 0): ?>
<div class="card shadow p-4 mb-4">
    <h6 class="fw-bold mb-3">Progress Pembayaran Tagihan</h6>
    <?php 
        $total = $data['total_tagihan'] ?? 0;
        $bayar = $data['pembayaran'] ?? 0;
        $persen = $total > 0 ? round(($bayar / $total) * 100) : 0;
    ?>
    <div class="progress mb-2" style="height: 25px;">
        <div id="warga-progress_bar" class="progress-bar bg-success" role="progressbar" style="width: <?= $persen ?>%" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100">
            <?= $persen ?>%
        </div>
    </div>
    <small class="text-muted">Telah membayar Rp<span id="warga-progress_bayar"><?= number_format($bayar, 0, ',', '.') ?></span> dari Rp<span id="warga-progress_total"><?= number_format($total, 0, ',', '.') ?></span></small>
</div>
<?php endif; ?>

<!-- TAGIHAN BELUM BAYAR -->
<?php if (!empty($data['tagihan_belum_bayar'])): ?>
<div class="card shadow p-4 mb-4 border-start border-danger border-4">
    <h5 class="fw-bold mb-3 text-danger">
        <i class="bi bi-exclamation-circle me-2"></i>Tagihan Belum Dibayar
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="50px"><input type="checkbox" id="selectAllDashboard" class="form-check-input"></th>
                    <th>No</th>
                    <th>Jenis Iuran</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                    $total_hutang = 0;
                    $no = 1;
                    foreach($data['tagihan_belum_bayar'] as $t): 
                    $total_hutang += $t['jumlah'];
                ?>
                <tr>
                    <td>
                        <input type="checkbox" class="form-check-input payment-checkbox" name="pembayaran_ids[]" value="<?= $t['id_pembayaran'] ?>" data-amount="<?= $t['jumlah'] ?>" data-label="<?= htmlspecialchars($t['nama_iuran'], ENT_QUOTES) ?>">
                    </td>
                    <td><?= $no++ ?></td>
                    <td>
                        <strong><?= $t['nama_iuran'] ?></strong>
                    </td>
                    <td class="text-end">
                        <span class="badge bg-danger fs-6">Rp<?= number_format($t['jumlah'], 0, ',', '.') ?></span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-warning">Belum Bayar</span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>

            <tfoot>
                <tr class="table-active fw-bold">
                    <td colspan="2" class="text-end">TOTAL HUTANG:</td>
                    <td></td>
                    <td class="text-end">
                        <span id="warga-total_hutang" class="badge bg-danger fs-6">Rp<?= number_format($total_hutang, 0, ',', '.') ?></span>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="mt-3">
        <!-- Hidden form to submit selected pembayaran -->
        <form id="paymentForm" method="POST" action="<?= BASEURL ?>/payment/create" style="display:none;">
            <input type="email" name="email" value="" />
        </form>

        <!-- Button to open payment sidebar -->
        <button type="button" class="btn btn-primary btn-lg" id="openSidebarBtnDashboard" data-bs-toggle="offcanvas" data-bs-target="#paymentSidebar" aria-controls="paymentSidebar">
            <i class="bi bi-credit-card me-2"></i>Bayar Tagihan Terpilih
        </button>
    </div>

    <div class="alert alert-danger mt-3 mb-0">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> Mohon segera melakukan pembayaran untuk semua iuran yang masih belum dibayar agar tidak terjadi tunggakan.
    </div>
</div>
<?php else: ?>
<div class="alert alert-success" role="alert">
    <i class="bi bi-check-circle me-2"></i>
    <strong>Selamat!</strong> Anda tidak memiliki tagihan yang belum dibayar. Status pembayaran Anda sudah lunas.
</div>
<?php endif; ?>

<!-- RIWAYAT PEMBAYARAN TERBARU -->
<div class="card shadow p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-receipt me-2"></i>Riwayat Pembayaran Terbaru
        </h5>
        <a href="<?= BASEURL ?>/payment/history" class="btn btn-sm btn-info">
            <i class="bi bi-history me-1"></i>Lihat Semua
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Jenis Iuran</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>

            <tbody id="warga-latest_tbody">
                <?php if (!empty($data['latest'])): ?>
                    <?php $no = 1; foreach ($data['latest'] as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_iuran'] ?></td>
                        <td class="text-center">
                            <?php 
                                echo $row['tanggal'] ? date('d/m/Y', strtotime($row['tanggal'])) : '-';
                            ?>
                        </td>
                        <td class="text-center">
                            <span class="badge <?= $row['status'] === 'Lunas' ? 'bg-success' : 'bg-warning' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <strong>Rp<?= number_format($row['jumlah'], 0, ',', '.') ?></strong>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox"></i> Belum ada riwayat pembayaran
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- RIWAYAT TRANSAKSI PAYMENT GATEWAY (MIDTRANS) -->
<?php if (!empty($data['payment_transactions'])): ?>
<div class="card shadow p-4 mb-4 border-start border-success border-4">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-credit-card me-2"></i>Transaksi Pembayaran Midtrans
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th class="text-end">Jumlah</th>
                    <th>Status</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach($data['payment_transactions'] as $t): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <small class="text-monospace"><?= substr($t['transaction_id'], 0, 20) ?>...</small>
                    </td>
                    <td class="text-end">
                        <strong>Rp<?= number_format($t['gross_amount'], 0, ',', '.') ?></strong>
                    </td>
                    <td>
                        <?php 
                            $statusBadge = [
                                'settlement' => '<span class="badge bg-success">Selesai</span>',
                                'pending' => '<span class="badge bg-warning text-dark">Menunggu</span>',
                                'expired' => '<span class="badge bg-danger">Expired</span>',
                                'cancelled' => '<span class="badge bg-secondary">Dibatalkan</span>',
                                'failed' => '<span class="badge bg-danger">Gagal</span>',
                            ];
                            echo $statusBadge[$t['status']] ?? '<span class="badge bg-info">Unknown</span>';
                        ?>
                    </td>
                    <td class="text-center">
                        <small><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></small>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailPayment<?= $t['id'] ?>">
                            <i class="bi bi-eye"></i>
                        </button>
                    </td>
                </tr>

                <!-- Modal Detail Pembayaran -->
                <div class="modal fade" id="detailPayment<?= $t['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detail Transaksi Pembayaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-2">
                                    <strong>ID Transaksi:</strong><br>
                                    <code><?= $t['transaction_id'] ?></code>
                                </p>
                                <p class="mb-2">
                                    <strong>Jumlah Pembayaran:</strong><br>
                                    <span class="fs-6 fw-bold text-success">Rp<?= number_format($t['gross_amount'], 0, ',', '.') ?></span>
                                </p>
                                <p class="mb-2">
                                    <strong>Email Notifikasi:</strong><br>
                                    <?= $t['customer_email'] ?>
                                </p>
                                <p class="mb-2">
                                    <strong>Status Pembayaran:</strong><br>
                                    <?php 
                                        $statusText = [
                                            'settlement' => 'Pembayaran Berhasil',
                                            'pending' => 'Menunggu Pembayaran',
                                            'expired' => 'Pembayaran Kadaluarsa',
                                            'cancelled' => 'Pembayaran Dibatalkan',
                                            'failed' => 'Pembayaran Gagal',
                                        ];
                                        echo $statusText[$t['status']] ?? 'Unknown';
                                    ?>
                                </p>
                                <p class="mb-0">
                                    <strong>Tanggal Transaksi:</strong><br>
                                    <?= date('d/m/Y H:i:s', strtotime($t['created_at'])) ?>
                                </p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <!-- Hidden form to submit selected pembayaran -->
        <form id="paymentForm" method="POST" action="<?= BASEURL ?>/payment/create" style="display:none;">
            <input type="email" name="email" value="" />
        </form>

        <!-- Button to open payment sidebar -->
        <button type="button" class="btn btn-primary" id="openSidebarBtnDashboard2" data-bs-toggle="offcanvas" data-bs-target="#paymentSidebar" aria-controls="paymentSidebar">
            <i class="bi bi-credit-card me-2"></i>Bayar Tagihan Sekarang
        </button>
    </div>
</div>
<?php endif; ?>

<!-- QUICK ACTION CARDS -->
<?php if (($data['tagihan'] ?? 0) > 0): ?>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow p-4 bg-light border-warning">
            <h5 class="fw-bold mb-2">
                <i class="bi bi-exclamation-circle text-warning me-2"></i>Ada Tagihan Menunggu
            </h5>
            <p class="mb-3">Anda memiliki tagihan sebesar:</p>
            <h3 class="fw-bold text-warning mb-3">Rp<?= number_format($data['tagihan'] ?? 0, 0, ',', '.') ?></h3>
            <a href="<?= BASEURL ?>/warga/tagihan" class="btn btn-warning btn-lg w-100">
                <i class="bi bi-credit-card me-2"></i>Bayar Sekarang
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow p-4 bg-light border-info">
            <h5 class="fw-bold mb-2">
                <i class="bi bi-info-circle text-info me-2"></i>Lihat Detail Lengkap
            </h5>
            <p class="mb-3">Kelola semua tagihan dan pembayaran Anda:</p>
            <div class="d-grid gap-2">
                <a href="<?= BASEURL ?>/warga/tagihan" class="btn btn-info">
                    <i class="bi bi-list-check me-2"></i>Tagihan Saya
                </a>
                <a href="<?= BASEURL ?>/payment/history" class="btn btn-outline-info">
                    <i class="bi bi-history me-2"></i>Riwayat Pembayaran
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
    .dashboard-card {
        border-radius: 12px;
    }
</style>

<script>
// Polling realtime setiap 10 detik untuk update dashboard warga
async function fetchWargaData(){
    try{
        const resp = await fetch('<?= BASEURL ?>' + '/dashboard/wargaData', {credentials: 'same-origin'});
        if(!resp.ok) return;
        const data = await resp.json();

        // Update summary cards
        document.getElementById('warga-total_tagihan').textContent = 'Rp ' + numberWithSep(data.total_tagihan || 0);
        document.getElementById('warga-tagihan').textContent = 'Rp ' + numberWithSep(data.tagihan || 0);
        document.getElementById('warga-pembayaran').textContent = 'Rp ' + numberWithSep(data.pembayaran || 0);
        
        // Update status badge
        const statusBadge = document.getElementById('warga-status_badge');
        if (statusBadge) {
            statusBadge.textContent = (data.status_terakhir || 'Belum Ada');
            statusBadge.className = (data.status_terakhir === 'Lunas' ? 'badge bg-success fs-6' : 'badge bg-danger fs-6');
        }

        // Update progress bar
        const total = data.total_tagihan || 0;
        const bayar = data.pembayaran || 0;
        const persen = total > 0 ? Math.round((bayar / total) * 100) : 0;
        const progressBar = document.getElementById('warga-progress_bar');
        if (progressBar) {
            progressBar.style.width = persen + '%';
            progressBar.textContent = persen + '%';
            progressBar.setAttribute('aria-valuenow', persen);
        }
        document.getElementById('warga-progress_bayar').textContent = numberWithSep(bayar);
        document.getElementById('warga-progress_total').textContent = numberWithSep(total);

        // Update riwayat pembayaran table
        if (data.latest) {
            const latestTbody = document.getElementById('warga-latest_tbody');
            if (latestTbody && data.latest.length > 0) {
                let html = '';
                data.latest.forEach((r, idx) => {
                    const tgl = r.tanggal ? new Date(r.tanggal).toLocaleDateString('id-ID') : '-';
                    html += `<tr>
                        <td>${idx + 1}</td>
                        <td>${escapeHtml(r.nama_iuran || '-')}</td>
                        <td class="text-center">${tgl}</td>
                        <td class="text-center"><span class="badge ${r.status === 'Lunas' ? 'bg-success' : 'bg-warning'}">${escapeHtml(r.status || '-')}</span></td>
                        <td class="text-end"><strong>Rp${numberWithSep(r.jumlah || 0)}</strong></td>
                    </tr>`;
                });
                latestTbody.innerHTML = html;
            } else if (latestTbody) {
                latestTbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted"><i class="bi bi-inbox"></i> Belum ada riwayat pembayaran</td></tr>';
            }
        }
    }catch(e){
        console.error('Error fetching warga data', e);
    }
}

function numberWithSep(x){
    return new Intl.NumberFormat('id-ID').format(x);
}

function escapeHtml(unsafe){
    return String(unsafe).replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#039;"}[m]; });
}

// Mulai polling
setInterval(fetchWargaData, 10000);
// Jalankan awal
fetchWargaData();
</script>
