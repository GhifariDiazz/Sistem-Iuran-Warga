
<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Riwayat Pembayaran</h3>
            <p class="text-muted mb-0">Nomor Rumah: <strong><?= $data['warga']['username'] ?? '-' ?></strong></p>
        </div>
        <a href="<?= BASEURL ?>/dashboard/warga" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Jenis Iuran</th>
                    <th class="text-center">Tanggal Pembayaran</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                    if (!empty($data['riwayat'])) {
                        $no = 1;
                        foreach($data['riwayat'] as $r): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <strong><?= $r['nama_iuran'] ?></strong>
                    </td>
                    <td class="text-center">
                        <?php 
                            echo $r['tanggal'] ? date('d/m/Y H:i', strtotime($r['tanggal'])) : '-';
                        ?>
                    </td>
                    <td class="text-center">
                        <?php if($r['status'] === 'Lunas'): ?>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>Lunas
                            </span>
                        <?php else: ?>
                            <span class="badge bg-warning">
                                <i class="bi bi-exclamation-circle me-1"></i>Belum Bayar
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <span class="fw-bold">Rp<?= number_format($r['jumlah'], 0, ',', '.') ?></span>
                    </td>
                </tr>
                <?php 
                        endforeach;
                    } else {
                ?>
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                        <p class="mt-3">Belum ada riwayat pembayaran</p>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<!-- STATISTIK -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success">
                <h6 class="mb-0 text-white">
                    <i class="bi bi-check-circle me-2"></i>Pembayaran Lunas
                </h6>
            </div>
            <div class="card-body">
                <h4 class="fw-bold text-success">
                    <?php 
                        $lunas = count(array_filter($data['riwayat'], function($r) {
                            return $r['status'] === 'Lunas';
                        }));
                        echo $lunas;
                    ?>
                </h4>
                <p class="text-muted mb-0">Transaksi yang sudah lunas</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h6 class="mb-0 text-dark">
                    <i class="bi bi-exclamation-circle me-2"></i>Belum Dibayar
                </h6>
            </div>
            <div class="card-body">
                <h4 class="fw-bold text-warning">
                    <?php 
                        $belum = count(array_filter($data['riwayat'], function($r) {
                            return $r['status'] !== 'Lunas';
                        }));
                        echo $belum;
                    ?>
                </h4>
                <p class="text-muted mb-0">Transaksi yang belum dibayar</p>
            </div>
        </div>
    </div>
</div>

<!-- TOTAL PEMBAYARAN -->
<div class="card mt-4">
    <div class="card-header bg-info">
        <h6 class="mb-0 text-white">
            <i class="bi bi-calculator me-2"></i>Total Pembayaran
        </h6>
    </div>
    <div class="card-body">
        <h3 class="fw-bold text-info">
            Rp<?php 
                $total = array_sum(array_column($data['riwayat'], 'jumlah'));
                echo number_format($total, 0, ',', '.');
            ?>
        </h3>
        <p class="text-muted mb-0">Total semua pembayaran yang telah dilakukan</p>
    </div>
</div>
