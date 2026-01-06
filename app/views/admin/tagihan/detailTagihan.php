
<div class="card shadow-sm p-4">
    <h4 class="fw-bold mb-3">
        Tagihan Warga - No Rumah <?= $data['warga']['no_rumah']; ?>
    </h4>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nama Iuran</th>
                <th>Tagihan</th>
                <th>Dibayar</th>
                <th>Sisa</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0;
            foreach ($data['tagihan'] as $t): 
                $sisa = $t['jumlah'] - $t['bayar'];
                $total += $sisa;
            ?>
            <tr>
                <td><?= $t['nama_iuran']; ?></td>
                <td>Rp<?= number_format($t['jumlah'],0,',','.'); ?></td>
                <td>Rp<?= number_format($t['bayar'],0,',','.'); ?></td>
                <td class="<?= $sisa > 0 ? 'text-danger fw-bold' : 'text-success'; ?>">
                    Rp<?= number_format($sisa,0,',','.'); ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="table-secondary fw-bold">
                <td colspan="3">Total Sisa Tagihan</td>
                <td>Rp<?= number_format($total,0,',','.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <a href="<?= BASEURL ?>/admin/tagihan" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

    <!-- Informasi Warga -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title">Informasi Warga</h6>
                    <p class="mb-2"><strong>Nama:</strong> <?= $data['warga']['nama_kepala_keluarga'] ?></p>
                    <p class="mb-2"><strong>No Rumah:</strong> <?= $data['warga']['no_rumah'] ?></p>
                    <p class="mb-0">
                        <strong>Status:</strong>
                        <?php if($data['warga']['status_aktif'] === 'Aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Nonaktif</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-title">Ringkasan Tagihan</h6>
                    <?php 
                    $totalIuran = 0;
                    $totalBayar = 0;
                    foreach($data['detail'] as $det) {
                        $totalIuran += $det['jumlah'];
                        $totalBayar += $det['bayar'];
                    }
                    $hutang = $totalIuran - $totalBayar;
                    ?>
                    <p class="mb-2"><strong>Total Iuran:</strong> Rp<?= number_format($totalIuran, 0, ',', '.') ?></p>
                    <p class="mb-2"><strong>Total Bayar:</strong> <span class="text-success">Rp<?= number_format($totalBayar, 0, ',', '.') ?></span></p>
                    <p class="mb-0">
                        <strong>Hutang:</strong> 
                        <?php if($hutang > 0): ?>
                            <span class="text-danger">Rp<?= number_format($hutang, 0, ',', '.') ?></span>
                        <?php else: ?>
                            <span class="text-success">Lunas</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Tagihan -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Iuran</th>
                    <th class="text-end">Jumlah Iuran</th>
                    <th class="text-end">Bayar</th>
                    <th class="text-end">Sisa</th>
                    <th>Status</th>
                    <th class="text-center">Tanggal Bayar</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach($data['detail'] as $det): 
                    $sisa = $det['jumlah'] - $det['bayar'];
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $det['nama_iuran'] ?></td>
                    <td class="text-end">Rp<?= number_format($det['jumlah'], 0, ',', '.') ?></td>
                    <td class="text-end">
                        <span class="text-success">Rp<?= number_format($det['bayar'], 0, ',', '.') ?></span>
                    </td>
                    <td class="text-end">
                        <?php if($sisa > 0): ?>
                            <span class="text-danger">Rp<?= number_format($sisa, 0, ',', '.') ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if($det['status_pembayaran'] === 'Lunas'): ?>
                            <span class="badge bg-success">Lunas</span>
                        <?php else: ?>
                            <span class="badge bg-warning">Belum Bayar</span>
                        <?php endif; ?>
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
            </tbody>
        </table>
    </div>

</div>
