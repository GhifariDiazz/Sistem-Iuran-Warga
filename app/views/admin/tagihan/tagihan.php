
<div class="card shadow-sm p-4">
    <h3 class="fw-bold mb-3">Tagihan Warga</h3>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>No Rumah</th>
                    <th>Kepala Keluarga</th>
                    <th>Status</th>
                    <th class="text-end">Total Iuran</th>
                    <th class="text-end">Total Bayar</th>
                    <th class="text-end">Hutang</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; 
                $totalSeluruhIuran = 0;
                $totalSeluruhBayar = 0;
                $totalSeluruhHutang = 0;
                foreach($data['tagihan'] as $t): 
                    $totalSeluruhIuran += $t['total_iuran'];
                    $totalSeluruhBayar += $t['total_bayar'];
                    $totalSeluruhHutang += $t['hutang'];
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= $t['no_rumah'] ?></strong></td>
                    <td><?= $t['nama_kepala_keluarga'] ?></td>

                    <td>
                        <?php if($t['status_aktif'] === 'Aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Nonaktif</span>
                        <?php endif; ?>
                    </td>

                    <td class="text-end">
                        Rp<?= number_format($t['total_iuran'], 0, ',', '.') ?>
                    </td>

                    <td class="text-end">
                        <span class="badge bg-info">Rp<?= number_format($t['total_bayar'], 0, ',', '.') ?></span>
                    </td>

                    <td class="text-end">
                        <?php if($t['hutang'] > 0): ?>
                            <span class="badge bg-danger">Rp<?= number_format($t['hutang'], 0, ',', '.') ?></span>
                        <?php else: ?>
                            <span class="badge bg-success">Lunas</span>
                        <?php endif; ?>
                    </td>

                    <td class="text-center">
                        <a href="<?= BASEURL ?>/admin/detailTagihan/<?= $t['id_warga'] ?>" 
                           class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> Lihat
                        </a>
                        
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>

            <tfoot>
                <tr class="table-secondary fw-bold">
                    <td colspan="4" class="text-end">TOTAL:</td>
                    <td class="text-end">Rp<?= number_format($totalSeluruhIuran, 0, ',', '.') ?></td>
                    <td class="text-end">Rp<?= number_format($totalSeluruhBayar, 0, ',', '.') ?></td>
                    <td class="text-end">
                        <span class="badge bg-danger fs-6">
                            Rp<?= number_format($totalSeluruhHutang, 0, ',', '.') ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= BASEURL ?>/admin/buatTagihan" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <?php if(empty($data['tagihan'])): ?>
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle"></i> Belum ada data warga
    </div>
    <?php endif; ?>

</div>
