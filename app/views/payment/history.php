<div class="card shadow-sm p-4">
    <h3 class="fw-bold mb-4">Riwayat Pembayaran</h3>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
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
                <?php if (empty($data['transactions'])): ?>
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2">Tidak ada riwayat pembayaran</p>
                    </td>
                </tr>
                <?php else: ?>
                    <?php $no = 1; foreach($data['transactions'] as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <small><?= $t['transaction_id'] ?></small>
                        </td>
                        <td class="text-end">
                            <strong>Rp<?= number_format($t['gross_amount'], 0, ',', '.') ?></strong>
                        </td>
                        <td>
                            <?php 
                                $statusBadge = [
                                    'settlement' => '<span class="badge bg-success">Selesai</span>',
                                    'pending' => '<span class="badge bg-warning">Menunggu</span>',
                                    'expired' => '<span class="badge bg-danger">Expired</span>',
                                    'cancelled' => '<span class="badge bg-secondary">Dibatalkan</span>',
                                    'failed' => '<span class="badge bg-danger">Gagal</span>',
                                ];
                                echo $statusBadge[$t['status']] ?? '<span class="badge bg-info">Unknown</span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?= $t['id'] ?>">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        </td>
                    </tr>

                    <!-- Detail Modal -->
                    <div class="modal fade" id="detailModal<?= $t['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Transaksi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>ID Transaksi:</strong> <br><?= $t['transaction_id'] ?></p>
                                    <p><strong>Jumlah:</strong> <br>Rp<?= number_format($t['gross_amount'], 0, ',', '.') ?></p>
                                    <p><strong>Status:</strong> <br>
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
                                    <p><strong>Email:</strong> <br><?= $t['customer_email'] ?></p>
                                    <p><strong>Tanggal Pembayaran:</strong> <br><?= date('d/m/Y H:i:s', strtotime($t['created_at'])) ?></p>
                                    <?php if ($t['midtrans_response']): ?>
                                    <hr>
                                    <p><strong>Detail Response:</strong></p>
                                    <small class="text-muted"><pre><?= json_encode(json_decode($t['midtrans_response']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?></pre></small>
                                    <?php endif; ?>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
